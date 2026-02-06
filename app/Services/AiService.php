<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\LeadNote;
use Illuminate\Support\Str;

class AiService
{
    /**
     * Calculate a lead score (0-100) based on weighted factors.
     */
    public function calculateLeadScore(Lead $lead): int
    {
        $score = 0;

        // Deal value score (0-30 points)
        $score += $this->scoreByValue((float) $lead->value);

        // Activity score (0-25 points) - based on notes count
        $notesCount = $lead->notes()->count();
        $score += min(25, $notesCount * 5);

        // Source quality score (0-20 points)
        $score += $this->scoreBySource($lead->source);

        // Recency score (0-15 points) - days since last activity
        $score += $this->scoreByRecency($lead);

        // Status progression score (0-10 points)
        $score += $this->scoreByStatus($lead->status);

        return min(100, max(0, $score));
    }

    /**
     * Generate AI follow-up email suggestion based on lead context.
     */
    public function generateFollowUpEmail(Lead $lead): array
    {
        $lead->load(['contact', 'company', 'notes' => fn($q) => $q->latest()->limit(3)]);

        $contactName = $lead->contact ? $lead->contact->full_name : 'there';
        $companyName = $lead->company ? $lead->company->name : 'your company';

        $templates = $this->getEmailTemplatesByStatus($lead->status);
        $template = $templates[array_rand($templates)];

        return [
            'subject' => str_replace(
                ['{contact_name}', '{company_name}', '{lead_title}'],
                [$contactName, $companyName, $lead->title],
                $template['subject']
            ),
            'body' => str_replace(
                ['{contact_name}', '{company_name}', '{lead_title}', '{value}'],
                [$contactName, $companyName, $lead->title, number_format((float)$lead->value, 2)],
                $template['body']
            ),
            'tone' => $template['tone'],
        ];
    }

    /**
     * Generate a summary of lead conversation notes.
     */
    public function summarizeNotes(Lead $lead): string
    {
        $notes = $lead->notes()->with('user')->orderBy('created_at', 'desc')->get();

        if ($notes->isEmpty()) {
            return 'No conversation notes available for this lead.';
        }

        $totalNotes = $notes->count();
        $authors = $notes->pluck('user.name')->unique()->implode(', ');
        $latestNote = $notes->first();
        $dateRange = $notes->last()->created_at->format('M d') . ' - ' . $notes->first()->created_at->format('M d, Y');

        // Extract key themes using word frequency
        $allContent = $notes->pluck('content')->implode(' ');
        $keywords = $this->extractKeywords($allContent);
        $keyThemes = implode(', ', array_slice($keywords, 0, 5));

        // Sentiment overview
        $sentiments = $notes->pluck('sentiment')->countBy();
        $dominantSentiment = $sentiments->sortDesc()->keys()->first() ?? 'neutral';

        return "📊 Summary of {$totalNotes} notes ({$dateRange})\n" .
               "👥 Contributors: {$authors}\n" .
               "🔑 Key themes: {$keyThemes}\n" .
               "💭 Overall sentiment: {$dominantSentiment}\n" .
               "📝 Latest: \"{$latestNote->content}\" — {$latestNote->user->name}";
    }

    /**
     * Analyze sentiment of a text (positive, neutral, negative).
     */
    public function analyzeSentiment(string $text): string
    {
        $text = Str::lower($text);

        $positiveWords = ['great', 'excellent', 'good', 'happy', 'interested', 'excited', 'agree',
            'love', 'perfect', 'wonderful', 'fantastic', 'amazing', 'positive', 'success',
            'pleased', 'satisfied', 'confident', 'approve', 'deal', 'yes', 'absolutely',
            'progress', 'opportunity', 'growth', 'benefit', 'advantage', 'win'];

        $negativeWords = ['bad', 'poor', 'unhappy', 'disappointed', 'angry', 'frustrated',
            'complaint', 'issue', 'problem', 'delay', 'cancel', 'reject', 'no', 'never',
            'lost', 'fail', 'wrong', 'difficult', 'expensive', 'concern', 'worried',
            'decline', 'refuse', 'negative', 'unfortunately', 'risk'];

        $positiveCount = 0;
        $negativeCount = 0;

        foreach ($positiveWords as $word) {
            $positiveCount += substr_count($text, $word);
        }
        foreach ($negativeWords as $word) {
            $negativeCount += substr_count($text, $word);
        }

        if ($positiveCount > $negativeCount + 1) return 'positive';
        if ($negativeCount > $positiveCount + 1) return 'negative';
        return 'neutral';
    }

    // --- Private scoring helpers ---

    private function scoreByValue(float $value): int
    {
        if ($value >= 100000) return 30;
        if ($value >= 50000) return 25;
        if ($value >= 25000) return 20;
        if ($value >= 10000) return 15;
        if ($value >= 5000) return 10;
        if ($value >= 1000) return 5;
        return 2;
    }

    private function scoreBySource(?string $source): int
    {
        return match ($source) {
            'referral' => 20,
            'website' => 15,
            'social_media' => 12,
            'email' => 10,
            'cold_call' => 8,
            'other' => 5,
            default => 3,
        };
    }

    private function scoreByRecency(Lead $lead): int
    {
        $lastActivity = $lead->last_contacted_at ?? $lead->updated_at;
        $daysSince = now()->diffInDays($lastActivity);

        if ($daysSince <= 1) return 15;
        if ($daysSince <= 3) return 12;
        if ($daysSince <= 7) return 9;
        if ($daysSince <= 14) return 6;
        if ($daysSince <= 30) return 3;
        return 0;
    }

    private function scoreByStatus(string $status): int
    {
        return match ($status) {
            'proposal' => 10,
            'qualified' => 8,
            'contacted' => 5,
            'new' => 3,
            'won' => 10,
            'lost' => 0,
            default => 0,
        };
    }

    private function extractKeywords(string $text): array
    {
        $stopWords = ['the', 'a', 'an', 'is', 'are', 'was', 'were', 'be', 'been', 'being',
            'have', 'has', 'had', 'do', 'does', 'did', 'will', 'would', 'could', 'should',
            'may', 'might', 'can', 'shall', 'to', 'of', 'in', 'for', 'on', 'with', 'at',
            'by', 'from', 'as', 'into', 'through', 'during', 'before', 'after', 'above',
            'below', 'up', 'down', 'out', 'off', 'over', 'under', 'again', 'further',
            'then', 'once', 'and', 'but', 'or', 'nor', 'not', 'so', 'yet', 'both',
            'each', 'few', 'more', 'most', 'other', 'some', 'such', 'no', 'only',
            'own', 'same', 'than', 'too', 'very', 'just', 'because', 'this', 'that',
            'these', 'those', 'i', 'me', 'my', 'we', 'our', 'you', 'your', 'he', 'him',
            'she', 'her', 'it', 'its', 'they', 'them', 'their', 'what', 'which', 'who'];

        $words = str_word_count(Str::lower($text), 1);
        $words = array_filter($words, fn($w) => strlen($w) > 3 && !in_array($w, $stopWords));

        $frequency = array_count_values($words);
        arsort($frequency);

        return array_keys(array_slice($frequency, 0, 10));
    }

    private function getEmailTemplatesByStatus(string $status): array
    {
        $templates = [
            'new' => [
                [
                    'subject' => 'Introduction — {lead_title}',
                    'body' => "Hi {contact_name},\n\nThank you for your interest in our services. I noticed {company_name} could benefit from what we offer regarding {lead_title}.\n\nI'd love to schedule a quick 15-minute call to understand your needs better.\n\nBest regards",
                    'tone' => 'friendly',
                ],
            ],
            'contacted' => [
                [
                    'subject' => 'Following up — {lead_title}',
                    'body' => "Hi {contact_name},\n\nI wanted to follow up on our previous conversation about {lead_title}. I believe we can provide significant value to {company_name}.\n\nWould you have time this week for a deeper discussion?\n\nBest regards",
                    'tone' => 'professional',
                ],
            ],
            'qualified' => [
                [
                    'subject' => 'Custom Proposal for {company_name} — {lead_title}',
                    'body' => "Hi {contact_name},\n\nBased on our discussions, I've prepared a tailored approach for {company_name} regarding {lead_title}, valued at \${value}.\n\nI'd like to walk you through the details. When works best for a call?\n\nBest regards",
                    'tone' => 'confident',
                ],
            ],
            'proposal' => [
                [
                    'subject' => 'Next Steps — {lead_title}',
                    'body' => "Hi {contact_name},\n\nI wanted to check in on the proposal for {lead_title} we shared with {company_name}. I'm here to answer any questions or clarify details.\n\nLooking forward to moving this forward together.\n\nBest regards",
                    'tone' => 'persistent',
                ],
            ],
        ];

        return $templates[$status] ?? $templates['contacted'];
    }
}
