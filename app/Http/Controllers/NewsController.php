<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class NewsController extends Controller
{
    /**
     * All published articles.
     *
     * @return array<int, array{slug: string, category: string, date: string, title: string, excerpt: string, image: string, body: array<int, string>}>
     */
    private function articles(): array
    {
        return [
            [
                'slug' => 'fed-rate-decision-savings',
                'category' => 'Interest Rates',
                'date' => 'May 2, 2026',
                'title' => 'Fed Rate Decision: What It Means for Your Savings Account',
                'excerpt' => 'The Federal Reserve held rates steady this quarter. Here\'s how that decision directly impacts the interest you earn on deposits.',
                'image' => 'images/news/rates.jpg',
                'body' => [
                    'The Federal Reserve held interest rates steady this quarter, marking the third consecutive pause after a prolonged tightening cycle. For savers, the message is clear: the rates you locked in earlier remain some of the most attractive the fund has offered in years.',
                    'When the Fed holds rates steady, banks typically keep deposit rates competitive to retain member funds. At Cresthaven Bank, our Smart Saver account continues to earn an annual rate of 3.50%, while fixed deposit plans reach up to 5.75% for longer terms.',
                    'Financial advisors recommend reviewing your allocation now. Members with idle cash sitting in low-yield accounts may want to consider laddering fixed deposits — splitting a larger sum across 30-day, 90-day, and 12-month terms to balance liquidity and returns.',
                    'The fund will continue monitoring rate decisions and communicate any changes to deposit rates directly to members by email. As always, every rate adjustment will appear on your ledger with a full reference number.',
                ],
            ],
            [
                'slug' => 'instant-cross-border-transfers',
                'category' => 'Digital Banking',
                'date' => 'Apr 28, 2026',
                'title' => 'Introducing Instant Cross Border Transfers with Zero Fees',
                'excerpt' => 'Launching a new international transfer feature allowing customers to send money globally in seconds with no hidden charges.',
                'image' => 'images/news/transfers.jpg',
                'body' => [
                    'We are pleased to announce the launch of instant cross-border transfers for all Cresthaven Bank members. Send money to family, partners, and businesses in over 40 countries with settlement in seconds — not days.',
                    'The new transfer rail operates around the clock, including weekends and holidays. Transfers under $1,000 are processed instantly, while larger amounts receive priority routing for same-day settlement.',
                    'Members can initiate transfers directly from their dashboard or the mobile app. Every transfer is recorded on your ledger with a unique reference number, and you will receive an email confirmation the moment funds move.',
                    'As part of our commitment to transparent pricing, cross-border transfers carry zero fund fees. Only the standard network settlement cost applies, shown upfront before you confirm — never hidden.',
                ],
            ],
            [
                'slug' => 'emergency-fund-six-months',
                'category' => 'Financial Planning',
                'date' => 'Apr 15, 2026',
                'title' => '5 Steps to Build a Six Month Emergency Fund in 2026',
                'excerpt' => 'Financial advisors share actionable strategies for creating a robust safety net, no matter where you are in your savings journey.',
                'image' => 'images/news/emergency-fund.jpg',
                'body' => [
                    'An emergency fund is the foundation of financial security — enough liquid savings to cover three to six months of essential expenses without touching long-term investments. Our advisors have helped thousands of members build theirs; here is the framework they recommend.',
                    'Step one: calculate your essential monthly expenses — housing, food, transport, insurance, and minimum debt payments. Multiply by six to find your target. Step two: open or designate a dedicated Smart Saver account so emergency funds never mix with everyday spending.',
                    'Step three: automate. Set a recurring transfer the day after your income arrives — even small amounts compound. Step four: resist the urge to invest the fund aggressively; emergency money belongs in stable, accessible deposits, not the market.',
                    'Step five: replenish after use. If you ever dip into the fund, treat rebuilding it as a non-negotiable monthly priority until it is whole again. Members can track progress on their dashboard at any time.',
                ],
            ],
        ];
    }

    /**
     * Show the news listing page.
     */
    public function index(): View
    {
        return view('news.index', ['articles' => $this->articles()]);
    }

    /**
     * Show a single article.
     */
    public function show(string $slug): View
    {
        $article = collect($this->articles())->firstWhere('slug', $slug);

        abort_if($article === null, 404);

        $related = collect($this->articles())
            ->reject(fn (array $a) => $a['slug'] === $slug)
            ->take(2)
            ->values()
            ->all();

        return view('news.show', ['article' => $article, 'related' => $related]);
    }
}
