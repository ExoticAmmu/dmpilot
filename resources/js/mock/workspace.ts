export interface MockWorkspace {
    id: number;
    name: string;
    slug: string;
    plan: 'Free' | 'Starter' | 'Pro' | 'Agency';
    plan_status: 'active' | 'trialing' | 'past_due' | 'canceled';
    messages_used: number;
    messages_limit: number;
    contacts_count: number;
    accounts_used: number;
    accounts_limit: number;
    timezone: string;
    currency: 'INR' | 'USD';
}

export const mockWorkspace: MockWorkspace = {
    id: 1,
    name: 'Studio Aanya',
    slug: 'studio-aanya',
    plan: 'Pro',
    plan_status: 'active',
    messages_used: 2140,
    messages_limit: 5000,
    contacts_count: 1482,
    accounts_used: 2,
    accounts_limit: 3,
    timezone: 'Asia/Kolkata',
    currency: 'INR',
};

export const mockWorkspacesList = [
    mockWorkspace,
    {
        id: 2,
        name: 'Aanya Personal Brand',
        slug: 'aanya-personal',
        plan: 'Starter' as const,
        plan_status: 'active' as const,
        messages_used: 412,
        messages_limit: 1000,
        contacts_count: 320,
        accounts_used: 1,
        accounts_limit: 1,
        timezone: 'Asia/Kolkata',
        currency: 'INR' as const,
    },
];
