<?php
if (!defined('APP_ROOT')) { http_response_code(403); die('Direct access forbidden.'); }
// The Data Brain: Centralized content management
$author_name = "Manuj Mittal";
$developer_name = "Kshitij Bhilare";

$books = [
    [
        "id" => "eternal-archive",
        "title" => "PERSONAL <Br>OPERATING SYSTEM<sup style='font-size:0.55em; vertical-align:super; line-height:0;'>&copy;</sup>",
        "tag" => "Signature Release",
        "meta" => "Philosophical Fiction",
        "price_start" => "$5.23",
        "amazon_url" => "https://www.amazon.com/dp/B0H2RZTJC8",
        "formats" => [
            "hardcover" => ["price" => "28.99", "label" => "Premium Hardcover Edition", "url" => "https://www.amazon.com/dp/B0H6Q7S44D"],
            "paperback" => ["price" => "14.50", "label" => "Classic Paperback Edition", "url" => "https://www.amazon.com/dp/B0H6R1L3DT"],
            "amazon Kindle" => ["price" => "5.23", "label" => "Digital Edition for Kindle", "url" => "https://www.amazon.com/dp/B0H2RZTJC8"],
            "apple iBOOK" => ["price" => "5.23", "label" => "Digital Edition for Apple Devices", "url" => "http://books.apple.com/us/book/id6785050847"]
        ],
        "desc" => "Book on upskilling personal life management. A series of thought provoking reflective quotations to help you maximize your performance.",
        "image" => "book cover.jpeg",
        "status" => "available"
    ],
    [
        "id" => "flip-the-script",
        "title" => "EDUCATIONAL <br>LUMINARIES",
        "cover_title" => "CHAPTER",
        "tag" => "New Release",
        "amazon_url" => "https://www.amazon.com/dp/B0HJLDGKJ6",
        "formats" => [
            "paperback" => ["price" => "14.50", "label" => "Classic Paperback Edition", "url" => "https://a.co/d/03Dy3ncS"],
            "amazon Kindle" => ["price" => "5.23", "label" => "Digital Edition for Kindle", "url" => "https://www.amazon.com/dp/B0HJLDGKJ6"]
        ],
        "desc" => "Book geared towards the Education sector. Co-Authors (Educators) from across the globe discuss ways on how to reimagine curriculum and learning objectives in this fast evolving world.",
        "image" => "assets/educational-luminaries-full.jpg",
        "image_alt" => "Front and back covers of Educational Luminaries: Flipping the Script for Learners of Today and Tomorrow",
        "image_mockup" => true,
        "image_wide" => true,
        "status" => "available"
    ]
];

// Published articles. Each card links to the article on the publisher's site.
// Add new ones anywhere in the list: the page sorts them by date, newest first.
// "date" is YYYY-MM-DD. "logo" is the publication's logo; until that file
// exists, the card shows a badge with the publication's initials instead.
$articles = [
    [
        "date" => "2020-08-09",
        "publication" => "New Orleans CityBusiness",
        "logo" => "assets/press/new-orleans-citybusiness.png",
        "title" => "Purchasing daycare facilities in 2020",
        "url" => "https://neworleanscitybusiness.com/blog/2020/08/09/purchasing-daycare-facilities-in-2020/",
        "summary" => "Purchasing daycare facilities in 2020 required careful consideration of financial risks, regulations, and pandemic-related challenges."
    ],
    [
        "date" => "2026-08-17",
        "publication" => "Patch",
        "logo" => "assets/press/patch.png",
        "title" => "How Manuj Mittal is bridging the skill gap between Rochester, NY employers' expectations and university graduates",
        "url" => "https://patch.com/new-york/rochester-ny/classifieds/recommendation/594411/how-manuj-mittal-is-bridging-the-skill-gap-b-w-rochester-ny-employers-expectations-uni-graduates",
        "summary" => "Manuj Mittal connects Rochester employers and university graduates by aligning student skills with workforce expectations."
    ],
    [
        "date" => "2026-08-20",
        "publication" => "Madison Graph",
        "logo" => "assets/press/madison-graph.png",
        "title" => "How AI Watermarks Could Change Hiring and the Future of Work",
        "url" => "https://madisongraph.com/how-ai-watermarks-could-change-hiring-and-the-future-of-work/",
        "summary" => "AI watermarks may expose generated applications, making demonstrated judgment, experiential learning, and workplace readiness essential."
    ],
    [
        "date" => "2026-08-31",
        "publication" => "Cranberry Journal",
        "logo" => "assets/press/cranberry-journal.png",
        "title" => "As U.S. Debt Passes \$40 Trillion, Manuj Mittal Warns of a Narrowing Talent Pipeline",
        "url" => "https://cranberryjournal.com/national/debt-40-trillion-talent-pipeline/",
        "summary" => "Rising U.S. debt, restrictive immigration policies, and AI disruption threaten America's future skilled talent pipeline."
    ],
    [
        "date" => "2026-09-09",
        "publication" => "Global Banking & Finance Review",
        "logo" => "assets/press/global-banking-finance-review.png",
        "title" => "How Manuj Mittal Is Rethinking Career Readiness for Finance and Accounting Graduates",
        "url" => "https://www.globalbankingandfinance.com/how-manuj-mittal-is-rethinking-career-readiness-for-finance-and-accounting-graduates/",
        "summary" => "Mittal urges universities to embed experiential learning, preparing finance and accounting graduates for AI-transformed careers."
    ],
    [
        "date" => "2026-10-03",
        "publication" => "Suite646",
        "logo" => "assets/press/suite646.png",
        "title" => "New York's Student Housing Problem Is a Career Problem, Too",
        "url" => "https://suite646.com/article.html?s=new-yorks-student-housing-problem-is-a-career-problem-too",
        "summary" => "Student housing shortages create financial and logistical barriers that can limit students' academic and career opportunities."
    ],
    [
        "date" => "2026-10-13",
        "publication" => "Digital Journal",
        "logo" => "assets/press/digital-journal.png",
        "title" => "America is buying barrels. The bottleneck is refineries.",
        "url" => "https://www.digitaljournal.com/article/america-is-buying-barrels-the-bottleneck-is-refineries/",
        "summary" => "America's oil supply is growing, but limited refinery capacity constrains fuel production, creating economic bottlenecks."
    ],
    [
        "date" => "2026-10-27",
        "publication" => "Benzinga",
        "logo" => "assets/press/benzinga.png",
        "title" => "Manuj Mittal Says AI Is Not Eliminating Finance and Accounting Jobs. It Is Reshaping Entry-Level Roles.",
        "url" => "https://www.benzinga.com/partner/general/26/10/62620298/manuj-mittal-says-ai-not-eliminating-finance-and-accounting-jobs-it-reshaping-entry-level-roles",
        "summary" => "Manuj Mittal highlights how AI reshapes entry-level finance roles, threatening traditional training pathways and career development."
    ],
    [
        "date" => "2026-11-02",
        "publication" => "The Ritz Herald",
        "logo" => "assets/press/ritz-herald.png",
        "title" => "Manuj Mittal on the Real Cost of Payment Gateways and What It Means for Small Businesses",
        "url" => "https://ritzherald.com/manuj-mittal-on-the-real-cost-of-payment-gateways-and-what-it-means-for-small-businesses/",
        "summary" => "Manuj Mittal highlights how payment gateway reserves strain small businesses' cash flow, advocating greater financial transparency."
    ],
    [
        "date" => "2026-11-19",
        "publication" => "HackerNoon",
        "logo" => "assets/press/hackernoon.png",
        "title" => "Manuj Mittal on Why \u{201C}Most Tokens Aren't Securities\u{201D} Leaves Crypto With More Questions Than Answers",
        "url" => "https://hackernoon.com/manuj-mittal-on-why-most-tokens-arent-securities-leaves-crypto-with-more-questions-than-answers",
        "summary" => "Manuj Mittal highlights how regulatory uncertainty, despite cryptocurrency classification reforms, continues undermining investor confidence and institutional adoption."
    ],
    [
        "date" => "2026-12-22",
        "publication" => "The San Francisco Tribune",
        "logo" => "assets/press/san-francisco-tribune.png",
        "title" => "Manuj Mittal on What Warren Buffett Leaves Behind for Ordinary Investors",
        "url" => "https://thesanfranciscotribune.com/manuj-mittal-on-what-warren-buffett-leaves-behind-for-ordinary-investors/",
        "summary" => "Manuj Mittal explores Warren Buffett's investment legacy, emphasizing patience, financial discipline, informed decisions, and integrity."
    ]
];
?>
