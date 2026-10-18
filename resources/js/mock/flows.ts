export interface FlowTrigger {
    type: 'comment' | 'dm_keyword' | 'story_mention' | 'story_reply' | 'welcome' | 'ig_me_link';
    label: string;
    description: string;
    icon: string;
}

export interface FlowNode {
    id: string;
    type: 'trigger' | 'message' | 'question' | 'condition' | 'action' | 'delay' | 'end';
    title: string;
    subtitle?: string;
    category: 'trigger' | 'message' | 'logic' | 'data' | 'action';
    data: Record<string, any>;
    position: { x: number; y: number };
}

export interface FlowEdge {
    id: string;
    source: string;
    target: string;
    label?: string;
}

export interface Flow {
    id: string;
    name: string;
    description: string;
    accountHandle: string;
    status: 'live' | 'draft' | 'paused' | 'archived';
    trigger: FlowTrigger;
    runs7d: number;
    completionRate: number;
    lastEdited: string;
    owner: string;
    nodes: FlowNode[];
    edges: FlowEdge[];
}

export const mockFlows: Flow[] = [
    {
        id: 'flow-01',
        name: 'Comment GUIDE → send PDF',
        description: 'Auto-detects post comments with "GUIDE" or "LOOKBOOK", posts a public reply, then DMs the lookbook link and captures email.',
        accountHandle: '@aanya.designs',
        status: 'live',
        trigger: {
            type: 'comment',
            label: 'Post Comment Keyword',
            description: 'Keywords: GUIDE, LOOKBOOK on any recent post',
            icon: 'MessageSquareText'
        },
        runs7d: 1420,
        completionRate: 88.4,
        lastEdited: '2 hours ago',
        owner: 'Aanya',
        nodes: [
            {
                id: 'node-1',
                type: 'trigger',
                title: 'Comment Keyword: GUIDE',
                category: 'trigger',
                subtitle: 'Trigger on posts containing "GUIDE"',
                position: { x: 100, y: 150 },
                data: { keywords: ['GUIDE', 'LOOKBOOK'], publicReply: 'Sent you a DM! Check your requests ✨' }
            },
            {
                id: 'node-2',
                type: 'action',
                title: 'Public Reply',
                category: 'action',
                subtitle: 'Leave public comment under user',
                position: { x: 380, y: 150 },
                data: { variations: ['Sent to your DMs! Check requests 💌', 'Just DMed you the catalog link! ✨'] }
            },
            {
                id: 'node-3',
                type: 'message',
                title: 'Send DM with Follow Check',
                category: 'message',
                subtitle: 'Welcome text + Lookbook PDF button',
                position: { x: 680, y: 150 },
                data: { text: 'Hey {{contact.first_name}}! Thanks for checking our collection. Tap below to view the PDF.', buttonText: 'Open Bridal Lookbook' }
            },
            {
                id: 'node-4',
                type: 'question',
                title: 'Ask for Email',
                category: 'logic',
                subtitle: 'Save to {{contact.email}}',
                position: { x: 980, y: 150 },
                data: { prompt: 'Want a 10% exclusive coupon code sent to your inbox? Reply with your best email:', field: 'email' }
            },
            {
                id: 'node-5',
                type: 'action',
                title: 'Tag: Lead',
                category: 'data',
                subtitle: 'Apply tag "Lead"',
                position: { x: 1280, y: 150 },
                data: { tag: 'Lead' }
            }
        ],
        edges: [
            { id: 'e1-2', source: 'node-1', target: 'node-2' },
            { id: 'e2-3', source: 'node-2', target: 'node-3' },
            { id: 'e3-4', source: 'node-3', target: 'node-4' },
            { id: 'e4-5', source: 'node-4', target: 'node-5' }
        ]
    },
    {
        id: 'flow-02',
        name: 'Welcome message & Menu',
        description: 'Greets first-time direct message senders and displays interactive menu buttons for Catalog, Sizing, and Support.',
        accountHandle: '@aanya.designs',
        status: 'live',
        trigger: {
            type: 'welcome',
            label: 'First DM received',
            description: 'New conversations or after 30 days inactivity',
            icon: 'Sparkles'
        },
        runs7d: 840,
        completionRate: 94.2,
        lastEdited: '1 day ago',
        owner: 'Aanya',
        nodes: [],
        edges: []
    },
    {
        id: 'flow-03',
        name: 'Price enquiry & Catalog qualification',
        description: 'Qualifies customers asking about prices, captures their budget, and sends matching lookbook cards.',
        accountHandle: '@aanya.designs',
        status: 'live',
        trigger: {
            type: 'dm_keyword',
            label: 'DM Keywords: PRICE, COST',
            description: 'Keywords: price, pricing, cost, rate, charges',
            icon: 'Tag'
        },
        runs7d: 512,
        completionRate: 79.8,
        lastEdited: '3 days ago',
        owner: 'Aanya',
        nodes: [],
        edges: []
    },
    {
        id: 'flow-04',
        name: 'Giveaway entry & Story share verify',
        description: 'Automates entry for festive giveaway. Checks keyword, asks for tag proof, and tags user as Giveaway entrant.',
        accountHandle: '@aanya.shop',
        status: 'live',
        trigger: {
            type: 'story_reply',
            label: 'Story Reply: FESTIVE',
            description: 'Keyword: FESTIVE in story reply',
            icon: 'Flame'
        },
        runs7d: 960,
        completionRate: 91.5,
        lastEdited: '4 days ago',
        owner: 'Karan',
        nodes: [],
        edges: []
    },
    {
        id: 'flow-05',
        name: 'Order status check',
        description: 'Allows customers to enter their 4-digit order number and retrieves real-time status from logistics webhook.',
        accountHandle: '@aanya.shop',
        status: 'live',
        trigger: {
            type: 'dm_keyword',
            label: 'DM Keyword: ORDER',
            description: 'Keywords: order, track, status, courier',
            icon: 'Package'
        },
        runs7d: 388,
        completionRate: 85.0,
        lastEdited: '5 days ago',
        owner: 'Karan',
        nodes: [],
        edges: []
    },
    {
        id: 'flow-06',
        name: 'VIP Early Access Drop',
        description: 'Exclusive 2-hour early access flow for VIP tagged contacts before launching on the website.',
        accountHandle: '@aanya.designs',
        status: 'paused',
        trigger: {
            type: 'ig_me_link',
            label: 'Custom ig.me Link',
            description: 'Link: ig.me/m/aanya.designs?ref=vip2026',
            icon: 'Link'
        },
        runs7d: 140,
        completionRate: 98.0,
        lastEdited: '1 week ago',
        owner: 'Aanya',
        nodes: [],
        edges: []
    },
    {
        id: 'flow-07',
        name: 'Story Mention Auto-Thank You',
        description: 'Sends instant thank you message + discount voucher when any user mentions @aanya.designs in their story.',
        accountHandle: '@aanya.designs',
        status: 'draft',
        trigger: {
            type: 'story_mention',
            label: 'Story Mention',
            description: 'Any public story mention',
            icon: 'Camera'
        },
        runs7d: 0,
        completionRate: 0,
        lastEdited: '2 days ago',
        owner: 'Aanya',
        nodes: [],
        edges: []
    },
    {
        id: 'flow-08',
        name: 'Post-purchase feedback & Google Review',
        description: 'Sends a gentle review request 3 days after an order is marked delivered.',
        accountHandle: '@aanya.shop',
        status: 'draft',
        trigger: {
            type: 'dm_keyword',
            label: 'Customer Review Hook',
            description: 'Triggered via outbound webhook',
            icon: 'Star'
        },
        runs7d: 0,
        completionRate: 0,
        lastEdited: 'Yesterday',
        owner: 'Karan',
        nodes: [],
        edges: []
    }
];
