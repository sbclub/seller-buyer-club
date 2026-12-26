<?php

namespace App\Support;

/**
 * Every home page section staff can edit: its fields, their limits and the original text.
 * The admin form, its validation and the public page are all built from this one list.
 *
 * In headings, *stars* mark the words shown in the accent style, and {return_hours} is
 * replaced by the return window from config/sbc.php so that promise stays the same everywhere.
 */
final class HomePageSections
{
    /** Pages a link in the text may lead to. */
    public const PAGES = [
        'pages.faq' => 'FAQ',
        'pages.about' => 'About Us',
        'pages.contact' => 'Contact Us',
        'pages.shipping-policy' => 'Shipping Policy',
        'pages.return-exchange' => 'Returns & Exchanges',
        'pages.checkout-terms' => 'Checkout Terms',
        'pages.buyer-terms' => 'Buyer Terms',
        'manufacturers.index' => 'Manufacturers',
        'products.index' => 'Products',
        'quote.create' => 'Request a Quote',
    ];

    private const ACCENT = 'Put *stars* around the words you want in the accent style.';

    /**
     * In the order they appear on the page.
     *
     * @return array<string, array{label: string, description: string, icon: string, hideable: bool, image: ?array<string, mixed>, note: ?string, fields: array<string, array<string, mixed>>}>
     */
    public static function all(): array
    {
        return [
            'announcement' => self::section('Top line', 'The moving line above the menu.', 'megaphone', [
                'notes' => self::lines('Messages', ['Every manufacturer document-checked by SBC', 'Request a quote without an account', 'Goods inspected at our warehouse before dispatch', 'Lower unit prices for larger orders', 'One SBC contact for the whole order'], maxLines: 8, max: 80, help: 'One message per line, up to 8.'),
            ]),
            'hero' => self::section('Main banner', 'The headline, search box, buttons and picture at the top.', 'window', [
                'badge' => self::text('Small label', 'New', 12, required: false, help: 'The green label at the start of the line above the headline.'),
                'pill' => self::text('Line above the headline', 'Request a quote without an account', 60, required: false, help: 'Leads to the quote request form. Leave empty to remove it.'),
                'heading_start' => self::text('Headline: first word', 'Source', 24),
                'words' => self::lines('Headline: changing words', ['sports goods', 'cricket bats', 'footballs', 'yoga mats', 'gym gear', 'camping tents'], maxLines: 8, max: 16, help: 'One per line, up to 8. Keep each to 16 characters so it fits on a phone. Google and screen readers use the first one.'),
                'heading_end' => self::text('Headline: ending', 'in bulk from *Indian* manufacturers.', 70, help: self::ACCENT),
                'lead' => self::textarea('Text under the headline', 'Compare prices and minimum quantities, then send one request. The SBC team deals with the manufacturer, checks the goods and arranges dispatch.', 280),
                'button' => self::text('Main button', 'Request a Quote', 30, help: 'Leads to the quote request form.'),
                'button_guest' => self::text('Second button', 'List your factory', 30, help: 'Leads to manufacturer sign-up. People who are signed in see “Browse products” instead.'),
                'label_top_title' => self::text('Upper label on the picture', 'Verified manufacturer', 30),
                'label_top_text' => self::text('Upper label: small text', 'GST · PAN · business details', 40, required: false),
                'label_bottom_title' => self::text('Lower label on the picture', 'Checked before dispatch', 30),
                'label_bottom_text' => self::text('Lower label: small text', 'At SBC’s own warehouse', 40, required: false),
                'image_alt' => self::text('Picture description', 'Illustration of a sports goods workshop with cricket bats, balls and packed cartons', 160, required: false, help: 'Read aloud by screen readers and used by Google. Describe what the picture shows.'),
            ], hideable: false, image: [
                'default' => 'sports/hero-workshop.svg', 'min_width' => 600, 'min_height' => 700,
                'help' => 'JPG, PNG or WEBP, up to 4 MB. An upright picture of about 1000 × 1150 pixels works best.',
            ], note: 'The price label on the picture and the product count under the buttons come from live products.'),
            'statement' => self::section('Promise', 'The large sentence that darkens as people scroll.', 'chat-quote', [
                'kicker' => self::kicker('Why we built SBC'),
                'text' => self::textarea('Sentence', 'Sourcing in bulk shouldn’t mean guessing who to trust. We *check every manufacturer*, show *prices by order size*, and *inspect the goods* before they are dispatched — so buyers and makers can simply do business.', 400, help: self::ACCENT),
            ]),
            'audiences' => self::section('Buyers and manufacturers', 'Two tabs with three cards each.', 'people', [
                'kicker' => self::kicker('One team, two sides'),
                'heading' => self::heading('Built for *both* sides of the deal.'),
                'buyers_label' => self::text('First tab: name', 'For buyers', 20),
                'buyers' => self::cards('First tab: card', [
                    ['title' => 'Compare checked suppliers', 'text' => 'Filter approved products by sport, manufacturer and price. Minimum quantity, stock and lead time are shown the same way on each one.'],
                    ['title' => 'Sample before you scale', 'text' => 'Order a sample from the product page and check the finish before you commit to a bulk quantity.'],
                    ['title' => 'Protected orders', 'text' => 'You pay SBC, not a stranger. Goods are inspected at our warehouse before dispatch, and your details stay with SBC.'],
                ]),
                'manufacturers_label' => self::text('Second tab: name', 'For manufacturers', 20),
                'manufacturers' => self::cards('Second tab: card', [
                    ['title' => 'Get verified once', 'text' => 'Send your GST, PAN and business documents a single time. Approved suppliers carry the Verified badge.'],
                    ['title' => 'Price by volume', 'text' => 'Set a unit price for each order size, so bulk buyers see their rate at once.'],
                    ['title' => 'Orders, not cold calls', 'text' => 'SBC confirms quantity and specifications with the buyer, then brings you the order. You deliver to our warehouse and we ship.'],
                ]),
            ]),
            'process' => self::section('The four steps', 'Cards that stack while people scroll.', 'list-ol', [
                'kicker' => self::kicker('The process'),
                'heading' => self::heading("Four steps.\n*Zero guesswork.*"),
                'lead' => self::textarea('Text under the heading', 'SBC stays your contact at each stage, so you always know who to ask and what happens next.', 240),
                'steps' => self::items('Step', [
                    'title' => self::text('Title', '', 40),
                    'text' => self::textarea('Text', '', 240),
                    'tag_1' => self::text('First tag', '', 50, required: false),
                    'tag_2' => self::text('Second tag', '', 50, required: false),
                ], [
                    ['title' => 'Search and ask', 'text' => 'Compare approved products and send one request with your quantity and date. You get a reference number straight away.', 'tag_1' => 'Filter by sport and price', 'tag_2' => 'No account needed'],
                    ['title' => 'Approve a sample', 'text' => 'Ask for a sample, check quality and size, then agree the price and specifications for your volume with SBC.', 'tag_1' => 'Sample request form', 'tag_2' => 'Agreed specifications'],
                    ['title' => 'Production and quality check', 'text' => 'The manufacturer makes your order and delivers it to SBC. We inspect it against what was agreed.', 'tag_1' => 'Warehouse inspection', 'tag_2' => 'Manufacturer paid in stages'],
                    ['title' => 'Packed and dispatched', 'text' => 'SBC packs the goods and hands them to a logistics partner. If something is wrong, tell us and we handle it.', 'tag_1' => 'Standard packaging', 'tag_2' => 'Report defects within {return_hours} hours'],
                ]),
            ], note: self::RETURN_NOTE),
            'network' => self::section('Network and live counts', 'The dark panel with the map of India.', 'geo-alt', [
                'kicker' => self::kicker('The network'),
                'heading' => self::heading('Manufacturing hubs, *connected* to buyers nationwide.'),
                'lead' => self::textarea('Text under the heading', 'From sports goods centres such as Jalandhar and Meerut to shops, academies and institutions across India. SBC handles the request, the inspection and the dispatch.', 280),
            ], note: 'The counts of manufacturers, products, sports and states are always live.'),
            'sports' => self::section('Sports', 'The row of coloured sport cards.', 'trophy', [
                'kicker' => self::kicker('Sports'),
                'heading' => self::heading('Browse the *catalogue*.'),
            ], note: 'The cards come from Categories. Change their names and descriptions there.'),
            'products' => self::section('Products', 'The newest approved products.', 'box-seam', [
                'kicker' => self::kicker('Just listed'),
                'heading' => self::heading('Explore *products*.'),
                'lead' => self::textarea('Text under the heading', 'Prices are per unit, from the largest order to the smallest.', 240, required: false),
            ], note: 'The products are chosen automatically: the newest approved ones first.'),
            'manufacturers' => self::section('Featured manufacturers', 'Verified suppliers with approved products.', 'building-check', [
                'kicker' => self::kicker('Trusted suppliers'),
                'heading' => self::heading('Featured *manufacturers*.'),
                'lead' => self::textarea('Text under the heading', 'Document-verified suppliers with approved products.', 240, required: false),
            ], note: 'The manufacturers are chosen automatically.'),
            'commitments' => self::section('SBC’s commitments', 'Large statements that change by themselves. You can put real customer quotes here instead.', 'shield-check', [
                'kicker' => self::kicker('What SBC stands behind'),
                'items' => self::items('Statement', [
                    'tab' => self::text('Name', '', 40, help: 'For a quote, the customer’s name.'),
                    'hint' => self::text('Small text', '', 60, required: false, help: 'For a quote, the customer’s company.'),
                    'text' => self::textarea('Statement or quote', '', 220),
                    'link_label' => self::text('Link text', '', 40, required: false),
                    'link_page' => ['type' => 'page', 'label' => 'Link leads to', 'default' => '', 'required' => false, 'help' => null],
                ], [
                    ['tab' => 'Verification', 'hint' => 'Before a supplier is listed', 'text' => 'No supplier goes live until our team has checked its GST, PAN and business details.', 'link_label' => 'How verification works', 'link_page' => 'pages.faq'],
                    ['tab' => 'Inspection', 'hint' => 'Before goods leave', 'text' => 'Every order passes through our own warehouse, where it is inspected and packed before dispatch.', 'link_label' => 'Shipping Policy', 'link_page' => 'pages.shipping-policy'],
                    ['tab' => 'Payment', 'hint' => 'While your order is made', 'text' => 'You pay SBC, not a stranger. The manufacturer is paid in stages as the order moves forward.', 'link_label' => 'Checkout Terms', 'link_page' => 'pages.checkout-terms'],
                ]),
            ]),
            'blog' => self::section('Blog', 'The three newest published posts.', 'journal-richtext', [
                'kicker' => self::kicker('Latest from the Blog'),
                'heading' => self::heading('Notes on *sourcing* well.'),
            ], note: 'This section appears only while there are published posts.'),
            'faq' => self::section('Questions and answers', 'Short answers with a link to the full FAQ page.', 'question-circle', [
                'kicker' => self::kicker('FAQ'),
                'heading' => self::heading('Questions, *answered*.'),
                'items' => self::items('Question', [
                    'question' => self::text('Question', '', 140),
                    'answer' => self::textarea('Answer', '', 600),
                ], [
                    ['question' => 'How are manufacturers verified?', 'answer' => 'Each manufacturer sends its GST, PAN and business details. The SBC team checks them before the profile or any product goes live.'],
                    ['question' => 'Do I need an account to buy?', 'answer' => 'No. Send a quote request with what you need, how many and by when. You get a reference number straight away, and the SBC team replies with prices.'],
                    ['question' => 'Can I order a sample before a bulk order?', 'answer' => 'Yes. Use “Order Sample” on a product page. SBC arranges it with the manufacturer, so you can check the goods before you commit to a quantity.'],
                    ['question' => 'Can I contact manufacturers directly?', 'answer' => 'No. SBC handles all contact, payment and coordination. Your phone, email and address are not passed to the manufacturer.'],
                    ['question' => 'What if something arrives damaged or wrong?', 'answer' => 'Report it within {return_hours} hours of delivery, with photos, through the form on the Returns & Exchanges page. SBC reviews each report.'],
                ], min: 1, max: 12),
            ], note: self::RETURN_NOTE.' The separate FAQ page is not changed from here.'),
            'banner' => self::section('Final banner', 'The last call to action above the footer.', 'badge-ad', [
                'kicker' => self::kicker('Ready when you are'),
                'heading' => self::heading('Tell us what you need. *We’ll find who makes it.*'),
                'text' => self::textarea('Text', 'Which sports goods, how many and by when. One request, one reference number and one team until delivery.', 240),
                'button' => self::text('Main button', 'Request a Quote', 30, help: 'Leads to the quote request form.'),
                'button_guest' => self::text('Second button', 'Join as Manufacturer', 30, help: 'Leads to manufacturer sign-up. Hidden for people who are signed in.'),
            ], image: [
                'default' => 'sports/workshop.svg', 'min_width' => 1000, 'min_height' => 450,
                'help' => 'JPG, PNG or WEBP, up to 4 MB. A wide picture of about 1600 × 800 pixels works best. The left side is darkened behind the text.',
            ]),
        ];
    }

    private const RETURN_NOTE = 'Write {return_hours} where the return window belongs. It is filled in from the site settings, so it always matches the return policy.';

    /** @return array<string, mixed> the original text of a section */
    public static function defaults(string $section): array
    {
        return array_map(fn (array $field) => $field['default'], self::all()[$section]['fields']);
    }

    /** @param array<string, array<string, mixed>> $fields */
    private static function section(string $label, string $description, string $icon, array $fields, bool $hideable = true, ?array $image = null, ?string $note = null): array
    {
        return compact('label', 'description', 'icon', 'fields', 'hideable', 'image', 'note');
    }

    private static function text(string $label, string $default, int $max, bool $required = true, ?string $help = null): array
    {
        return ['type' => 'text'] + compact('label', 'default', 'max', 'required', 'help');
    }

    private static function textarea(string $label, string $default, int $max, bool $required = true, ?string $help = null): array
    {
        return ['type' => 'textarea'] + compact('label', 'default', 'max', 'required', 'help');
    }

    private static function kicker(string $default): array
    {
        return self::text('Small heading', $default, 40);
    }

    private static function heading(string $default): array
    {
        return ['type' => 'heading'] + self::textarea('Heading', $default, 90, help: self::ACCENT);
    }

    private static function lines(string $label, array $default, int $maxLines, int $max, ?string $help = null): array
    {
        return ['type' => 'lines', 'required' => true] + compact('label', 'default', 'maxLines', 'max', 'help');
    }

    /** A list of rows with the same fields. Without limits the number of rows is fixed. */
    private static function items(string $label, array $fields, array $default, ?int $min = null, ?int $max = null): array
    {
        return ['type' => 'items', 'min' => $min ?? count($default), 'max' => $max ?? count($default)] + compact('label', 'fields', 'default');
    }

    private static function cards(string $label, array $default): array
    {
        return self::items($label, ['title' => self::text('Title', '', 40), 'text' => self::textarea('Text', '', 220)], $default);
    }
}
