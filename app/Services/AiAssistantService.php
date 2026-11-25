<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use OpenAI\Laravel\Facades\OpenAI;
use Throwable;

class AiAssistantService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'mowing schedule frequency weekly biweekly height',
            'a' => 'Most Charlotte Bermuda and Zoysia lawns thrive on weekly mowing in peak season at 1–2 inches (Bermuda) or 1.5–2.5 inches (Zoysia). Tall fescue prefers 3–3.5 inches. We raise decks in drought stress and never remove more than one-third of the blade in a single visit.',
        ],
        [
            'q' => 'cost price estimate budget lawn care program',
            'a' => 'Weekly mowing in the Charlotte metro often starts around $45–$95 per visit depending on lot size and access. Full fertility + weed programs typically run $85–$160 per application. Annual packages are quoted after a site walk and grass-type check.',
        ],
        [
            'q' => 'fertilizer fertility nitrogen soil test',
            'a' => 'We build fertility calendars from soil tests — not guesswork. Warm-season lawns get staged nitrogen through the growing season; we pause heavy N in extreme heat and emphasize potassium for stress tolerance. Liquid and granular options are matched to irrigation coverage.',
        ],
        [
            'q' => 'aeration core dethatch thatch',
            'a' => 'Core aeration is best timed for warm-season grasses in late spring to early summer when they are actively growing. Tall fescue prefers early fall. We pull plugs, not spikes, so roots get oxygen and water into Charlotte clay.',
        ],
        [
            'q' => 'weed control crabgrass nutsedge pre emergent',
            'a' => 'Pre-emergent crabgrass barriers go down before soil temps climb in spring. Nutsedge and broadleaf weeds are treated selectively so desirable turf is not burned. Spot treatments beat blanket sprays when pressure is light.',
        ],
        [
            'q' => 'irrigation watering schedule drought',
            'a' => 'Deep, infrequent watering beats daily light sprinkles. Aim for about 1 inch per week including rainfall, early morning preferred. We can audit heads, coverage, and run times as an add-on to mowing contracts.',
        ],
        [
            'q' => 'schedule appointment quote lawn plan',
            'a' => 'Request a quote via our contact form or WhatsApp. A route manager confirms address, photos of the yard, grass type if known, and whether you need mowing-only or a full turf program.',
        ],
        [
            'q' => 'brown patches fungus disease summer',
            'a' => 'Brown patch and other summer diseases show up with humidity and night watering. We recommend culture first — raise mowing height, water early, improve airflow — then targeted fungicide when thresholds are hit.',
        ],
        [
            'q' => 'hoa commercial property campus',
            'a' => 'We service HOAs, apartments, and commercial campuses with mapped routes, consistent edging standards, and visit logs your board or facilities team can audit inside the Crestline ERP.',
        ],
        [
            'q' => 'overseed fall recovery bermuda zoysia fescue',
            'a' => 'Tall fescue lawns benefit from fall overseeding and aeration. Bermuda and Zoysia generally should not be overseeded with rye if you want a clean spring green-up — we plan recovery differently by species.',
        ],
    ];

    public function chat(string $message, string $context = 'public'): string
    {
        $message = trim($message);
        if ($message === '') {
            return 'Ask anything about lawn mowing, fertilization, aeration, weed control, irrigation, or Crestline turf programs.';
        }

        if ($this->hasOpenAiKey()) {
            try {
                $system = $this->systemPrompt($context);
                $result = OpenAI::chat()->create([
                    'model' => config('services.ai.openai_model', 'gpt-4o-mini'),
                    'messages' => [
                        ['role' => 'system', 'content' => $system],
                        ['role' => 'user', 'content' => $message],
                    ],
                    'temperature' => 0.4,
                ]);

                return trim($result->choices[0]->message->content ?? '') ?: $this->faqReply($message);
            } catch (Throwable) {
                // Fall through to Gemini, then FAQ.
            }
        }

        if ($this->hasGeminiKey()) {
            try {
                $reply = $this->geminiReply($message, $context);
                if ($reply !== null) {
                    return $reply;
                }
            } catch (Throwable) {
                // Fall through to FAQ demo mode.
            }
        }

        return $this->faqReply($message);
    }

    public function generateContent(string $type, string $topic): string
    {
        $prompt = match ($type) {
            'blog' => "Write a practical 400-word blog post outline and intro for Crestline Turf Partners about: {$topic}",
            'service' => "Write a persuasive service description for a lawn care offering: {$topic}",
            'email' => "Write a short homeowner follow-up email about: {$topic}",
            default => "Write helpful lawn care copy about: {$topic}",
        };

        return $this->chat($prompt, 'generator');
    }

    public function automationSuggestions(): string
    {
        return $this->chat(
            'Suggest 5 practical ERP automations for a US lawn care company using jobs, fertilizer inventory, invoices, and seasonal appointments.',
            'automation'
        );
    }

    public function troubleshoot(string $issue): string
    {
        return $this->chat(
            "Troubleshoot this lawn care / admin workflow issue and give step-by-step checks: {$issue}",
            'troubleshoot'
        );
    }

    protected function faqReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $token) {
                if ($token !== '' && Str::contains($hay, $token)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best.' (Demo AI mode — add OPENAI_API_KEY or GEMINI_API_KEY for live model replies.)';
        }

        return 'Thanks for asking Crestline Turf Partners. We provide weekly mowing, fertility programs, aeration, and weed control across Charlotte and the Carolinas. Share your address, lot size, and grass type for a tighter lawn plan. (Demo AI mode.)';
    }

    protected function systemPrompt(string $context): string
    {
        $base = 'You are the AI assistant for Crestline Turf Partners, a US lawn care company in Charlotte and the Carolinas. Be concise, practical, and turf-science aware about Bermuda, Zoysia, and tall fescue. Never invent pesticide legal advice; recommend following label rates and local ordinances.';

        return match ($context) {
            'generator' => $base.' Generate clear marketing or operational copy for lawn and turf care.',
            'automation' => $base.' Focus on Filament ERP workflows: leads, mow routes, fertilizer inventory, invoices, seasonal scheduling.',
            'troubleshoot' => $base.' Help staff diagnose turf, equipment, scheduling, invoice, or CRM issues step by step.',
            default => $base.' Answer customer FAQs about mowing, fertility, cost ranges, and next steps.',
        };
    }

    protected function hasOpenAiKey(): bool
    {
        return filled(config('openai.api_key')) || filled(env('OPENAI_API_KEY'));
    }

    protected function hasGeminiKey(): bool
    {
        return filled(config('services.ai.gemini_key'));
    }

    protected function geminiReply(string $message, string $context): ?string
    {
        $key = config('services.ai.gemini_key');
        $model = config('services.ai.gemini_model', 'gemini-1.5-flash');
        $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}";

        $response = Http::timeout(20)->post($url, [
            'contents' => [[
                'parts' => [[
                    'text' => $this->systemPrompt($context)."\n\nUser: {$message}",
                ]],
            ]],
        ]);

        if (! $response->successful()) {
            return null;
        }

        return data_get($response->json(), 'candidates.0.content.parts.0.text');
    }
}
