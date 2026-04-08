<?php

return [
    'defaults' => [
        'title' => 'Football Tickets and Live Events',
        'description' => 'Book football and live event tickets with secure checkout, instant confirmation, and trusted support on TicketGoo.',
        'keywords' => [
            'football tickets',
            'match tickets',
            'buy football tickets online',
            'live events tickets',
            'ticket booking platform',
            'TicketGoo',
        ],
        'image' => 'website-assets/images/og-image.jpg',
        'type' => 'website',
        'robots' => 'index,follow,max-image-preview:large,max-snippet:-1,max-video-preview:-1',
    ],

    'routes' => [
        'home' => [
            'title' => 'Football Tickets and Live Match Booking',
            'description' => 'Discover hot football matches, compare ticket categories, and book official seats in minutes.',
            'keywords' => [
                'football match tickets',
                'book football tickets',
                'live football events',
                'ticketgoo football',
            ],
        ],
        'football.matches' => [
            'title' => 'Football Matches and Ticket Categories',
            'description' => 'Browse upcoming football fixtures, filter by league and team, and reserve your seat before sell-out.',
            'keywords' => [
                'football fixtures',
                'football ticket categories',
                'league match tickets',
                'football tickets today',
            ],
        ],
        'matches.index' => [
            'title' => 'All Matches and Events',
            'description' => 'Explore all upcoming non-football and multi-sport matches with secure online ticket booking.',
            'keywords' => [
                'sports events tickets',
                'book event tickets online',
                'upcoming matches tickets',
            ],
        ],
        'leagues.index' => [
            'title' => 'Leagues and Tournaments',
            'description' => 'Find popular leagues and tournaments, then jump directly to available teams and match tickets.',
            'keywords' => [
                'football leagues',
                'tournament tickets',
                'league fixtures',
            ],
        ],
        'teams.index' => [
            'title' => 'Teams and Fan Ticket Access',
            'description' => 'Browse teams, track upcoming games, and secure your tickets for the next big showdown.',
            'keywords' => [
                'team tickets',
                'club match tickets',
                'buy team event tickets',
            ],
        ],
        'news.index' => [
            'title' => 'Football News and Match Insights',
            'description' => 'Read match updates, fan insights, and ticketing tips from the TicketGoo newsroom.',
            'keywords' => [
                'football news',
                'match insights',
                'ticket buying tips',
            ],
            'type' => 'article',
        ],
        'website.contact' => [
            'title' => 'Contact TicketGoo Support',
            'description' => 'Reach TicketGoo support for booking help, payment questions, and event ticket assistance.',
            'keywords' => [
                'ticket support',
                'contact ticketgoo',
                'booking help',
            ],
        ],
        'ticket.selection' => [
            'title' => 'Choose Ticket Category and Seats',
            'description' => 'Select ticket quantities, compare sections, and continue to secure checkout for your event.',
            'keywords' => [
                'choose match seats',
                'ticket categories',
                'secure ticket checkout',
            ],
        ],
        'ticket.contact-info' => [
            'title' => 'Checkout Contact and Billing Details',
            'description' => 'Complete your checkout details securely to finalize your event ticket booking.',
            'keywords' => [
                'ticket checkout',
                'secure event payment',
                'billing for tickets',
            ],
        ],
        'website.login' => [
            'title' => 'Sign In to TicketGoo',
            'description' => 'Sign in to manage your orders, profile, and ticket history.',
        ],
        'website.register' => [
            'title' => 'Create TicketGoo Account',
            'description' => 'Create an account to save bookings, track orders, and get faster checkout.',
        ],
    ],

    'noindex_route_patterns' => [
        'website.login',
        'website.register',
        'website.verify',
        'payment.verify',
        'payment.status',
        'orders.*',
        'website.profile',
        'website.tickets-history',
        'profile.*',
        'website.security',
        'search.global',
    ],

    'canonical_query_whitelist' => [
        'football.matches' => ['league', 'team', 'opponent_team', 'category', 'date_filter', 'date', 'month', 'start_date', 'end_date', 'page'],
        'matches.index' => ['game', 'page'],
        'leagues.index' => ['game', 'page'],
        'teams.index' => ['league', 'page'],
        'news.index' => ['page'],
    ],
];
