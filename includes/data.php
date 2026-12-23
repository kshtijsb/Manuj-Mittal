<?php
if (!defined('APP_ROOT')) { http_response_code(403); die('Direct access forbidden.'); }
// The Data Brain: Centralized content management
$author_name = "Manuj Mittal";
$developer_name = "Kshitij Bhilare";

$books = [
    [
        "id" => "eternal-archive",
        "title" => "PERSONAL <Br>OPERATING SYSTEM<sup style='font-size:0.55em; vertical-align:super; line-height:0;'>&copy;</sup>",
        "tag" => "Latest Release",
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
        "title" => "FLIP THE SCRIPT",
        "cover_title" => "CHAPTER",
        "tag" => "New Release",
        "amazon_url" => "https://www.amazon.com/dp/B0HJLDGKJ6",
        "formats" => [
            "paperback" => ["price" => "14.50", "label" => "Classic Paperback Edition", "url" => "https://a.co/d/03Dy3ncS"],
            "amazon Kindle" => ["price" => "5.23", "label" => "Digital Edition for Kindle", "url" => "https://www.amazon.com/dp/B0HJLDGKJ6"]
        ],
        "desc" => "",
        "image" => "assets/educational-luminaries.jpg",
        "image_alt" => "Cover of Educational Luminaries: Flipping the Script for Learners of Today and Tomorrow",
        "image_mockup" => true,
        "status" => "available"
    ]
];
?>