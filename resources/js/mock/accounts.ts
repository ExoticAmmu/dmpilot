export interface MockAccount {
    id: number;
    username: string;
    name: string;
    account_type: 'BUSINESS' | 'MEDIA_CREATOR';
    followers_count: number;
    profile_picture_url: string;
    status: 'connected' | 'expiring_soon' | 'needs_reconnect' | 'disconnected';
    expires_in_days: number;
    last_webhook_at: string;
    webhook_subscribed: boolean;
    active_flows_count: number;
}

export const mockAccounts: MockAccount[] = [
    {
        id: 1,
        username: 'aanya.designs',
        name: 'Aanya Sharma | Design & Art',
        account_type: 'BUSINESS',
        followers_count: 48200,
        profile_picture_url: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=256&q=80',
        status: 'connected',
        expires_in_days: 57,
        last_webhook_at: '2m ago',
        webhook_subscribed: true,
        active_flows_count: 5,
    },
    {
        id: 2,
        username: 'aanya.shop',
        name: 'Aanya Shop | Handcrafted Prints',
        account_type: 'BUSINESS',
        followers_count: 14300,
        profile_picture_url: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=256&q=80',
        status: 'expiring_soon',
        expires_in_days: 3,
        last_webhook_at: '18m ago',
        webhook_subscribed: true,
        active_flows_count: 2,
    },
    {
        id: 3,
        username: 'aanya.studio',
        name: 'Studio Aanya Atelier',
        account_type: 'MEDIA_CREATOR',
        followers_count: 8900,
        profile_picture_url: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=256&q=80',
        status: 'needs_reconnect',
        expires_in_days: 0,
        last_webhook_at: '4d ago',
        webhook_subscribed: false,
        active_flows_count: 1,
    },
];

export const mockInstagramAccounts = mockAccounts.map((acc) => ({
    ...acc,
    handle: `@${acc.username}`,
}));
