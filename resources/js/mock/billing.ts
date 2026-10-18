export interface PlanPrice {
    monthly: number;
    yearly: number;
    currency: 'INR' | 'USD';
    symbol: string;
}

export interface Plan {
    id: string;
    name: string;
    description: string;
    badge?: string;
    is_popular?: boolean;
    features: string[];
    limits: {
        accounts: number;
        messages_per_month: number;
        team_members: number;
    };
    pricing: {
        INR: PlanPrice;
        USD: PlanPrice;
    };
}

export const mockPlans: Plan[] = [
    {
        id: 'free',
        name: 'Free',
        description: 'For testing automations and setting up your first Instagram DM flow.',
        limits: {
            accounts: 1,
            messages_per_month: 500,
            team_members: 1,
        },
        features: [
            '1 Instagram Professional account',
            'Up to 500 automated DMs / month',
            '3 active visual flows',
            'Basic keyword & comment triggers',
            'Community support',
        ],
        pricing: {
            INR: { monthly: 0, yearly: 0, currency: 'INR', symbol: '₹' },
            USD: { monthly: 0, yearly: 0, currency: 'USD', symbol: '$' },
        },
    },
    {
        id: 'starter',
        name: 'Starter',
        description: 'For rising creators and solo sellers automating everyday DM inquiries.',
        limits: {
            accounts: 1,
            messages_per_month: 2000,
            team_members: 2,
        },
        features: [
            '1 Instagram Professional account',
            '2,000 automated DMs / month',
            'Unlimited visual flows',
            'Story mentions & reel comment triggers',
            'Audience CRM & CSV export',
            'Live chat shared inbox',
        ],
        pricing: {
            INR: { monthly: 999, yearly: 9990, currency: 'INR', symbol: '₹' },
            USD: { monthly: 12, yearly: 120, currency: 'USD', symbol: '$' },
        },
    },
    {
        id: 'pro',
        name: 'Pro',
        badge: 'Most Popular',
        is_popular: true,
        description: 'For established brands and digital creators scaling DM sales funnels.',
        limits: {
            accounts: 3,
            messages_per_month: 10000,
            team_members: 5,
        },
        features: [
            '3 Instagram Professional accounts',
            '10,000 automated DMs / month',
            'Full visual flow builder with logic branching',
            'Comment-to-DM with follow-gate checks',
            'HTTP Webhook node & external API sync',
            'Shared inbox with agent collision alerts',
            'Priority support & webhooks replay',
        ],
        pricing: {
            INR: { monthly: 2499, yearly: 24990, currency: 'INR', symbol: '₹' },
            USD: { monthly: 29, yearly: 290, currency: 'USD', symbol: '$' },
        },
    },
    {
        id: 'agency',
        name: 'Agency',
        description: 'For growth agencies managing client Instagram accounts at scale.',
        limits: {
            accounts: 10,
            messages_per_month: 50000,
            team_members: 15,
        },
        features: [
            '10 Instagram Professional accounts',
            '50,000 automated DMs / month',
            'Dedicated workspace per client',
            'Unlimited team seats & role permissions',
            'Custom CRM fields & segment triggers',
            'Dedicated account manager',
            'SLA & priority WhatsApp support',
        ],
        pricing: {
            INR: { monthly: 6999, yearly: 69990, currency: 'INR', symbol: '₹' },
            USD: { monthly: 79, yearly: 790, currency: 'USD', symbol: '$' },
        },
    },
];

export interface MockInvoice {
    id: string;
    number: string;
    date: string;
    amount: string;
    status: 'Paid' | 'Pending' | 'Failed';
    gateway: 'Razorpay' | 'PayPal';
    currency: 'INR' | 'USD';
    has_gst: boolean;
    cgst?: string;
    sgst?: string;
}

export const mockInvoices: MockInvoice[] = [
    {
        id: 'inv_101',
        number: 'INV-2026-0041',
        date: 'Oct 01, 2026',
        amount: '₹2,499.00',
        status: 'Paid',
        gateway: 'Razorpay',
        currency: 'INR',
        has_gst: true,
        cgst: '₹190.60',
        sgst: '₹190.60',
    },
    {
        id: 'inv_102',
        number: 'INV-2026-0032',
        date: 'Sep 01, 2026',
        amount: '₹2,499.00',
        status: 'Paid',
        gateway: 'Razorpay',
        currency: 'INR',
        has_gst: true,
        cgst: '₹190.60',
        sgst: '₹190.60',
    },
    {
        id: 'inv_103',
        number: 'INV-2026-0021',
        date: 'Aug 01, 2026',
        amount: '₹2,499.00',
        status: 'Paid',
        gateway: 'Razorpay',
        currency: 'INR',
        has_gst: true,
        cgst: '₹190.60',
        sgst: '₹190.60',
    },
];

export function formatPrice(amount: number | string, currency: 'INR' | 'USD' = 'INR'): string {
    if (typeof amount === 'string') return amount;
    if (currency === 'INR') {
        return `₹${amount.toLocaleString('en-IN')}`;
    }
    return `$${amount.toLocaleString('en-US')}`;
}
