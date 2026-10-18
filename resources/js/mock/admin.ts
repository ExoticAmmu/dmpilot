export interface AdminKpi {
    totalUsers: number;
    totalWorkspaces: number;
    connectedAccounts: number;
    activeSubscriptions: number;
    mrrInr: string;
    mrrUsd: string;
    churnRate: string;
    trialConversion: string;
    webhookSuccessRate: string;
    queueDepth: number;
    failedJobs: number;
    schedulerHeartbeat: string;
}

export interface AdminUserRow {
    id: string;
    name: string;
    email: string;
    plan: string;
    role: string;
    status: 'active' | 'suspended' | 'pending';
    provider: 'email' | 'google' | 'instagram' | 'facebook';
    joinedAt: string;
    connectedAccountsCount: number;
}

export interface WebhookLogEntry {
    id: string;
    gateway: 'Meta Instagram' | 'Razorpay' | 'PayPal';
    eventType: string;
    status: 'success' | 'failed' | 'retrying';
    payloadSnippet: string;
    timestamp: string;
    durationMs: number;
}

export interface AuditLogEntry {
    id: string;
    actor: string;
    action: string;
    target: string;
    ip: string;
    timestamp: string;
}

export const mockAdminKpis: AdminKpi = {
    totalUsers: 1284,
    totalWorkspaces: 948,
    connectedAccounts: 1820,
    activeSubscriptions: 312,
    mrrInr: '₹4,82,000',
    mrrUsd: '$9,420',
    churnRate: '2.1%',
    trialConversion: '14.8%',
    webhookSuccessRate: '99.2%',
    queueDepth: 4,
    failedJobs: 2,
    schedulerHeartbeat: 'Healthy (12s ago)'
};

export const mockAdminUsers: AdminUserRow[] = [
    { id: 'usr-101', name: 'Aanya Sen', email: 'aanya@studioperfect.in', plan: 'Pro', role: 'Owner', status: 'active', provider: 'google', joinedAt: '2026-08-12', connectedAccountsCount: 2 },
    { id: 'usr-102', name: 'Rohan Deshmukh', email: 'rohan@deshmukhmedia.com', plan: 'Agency', role: 'Owner', status: 'active', provider: 'email', joinedAt: '2026-08-18', connectedAccountsCount: 8 },
    { id: 'usr-103', name: 'Liam Miller', email: 'liam@millerstudio.co.uk', plan: 'Starter', role: 'Owner', status: 'active', provider: 'instagram', joinedAt: '2026-09-02', connectedAccountsCount: 1 },
    { id: 'usr-104', name: 'Elena Rostova', email: 'elena@travelvibe.ae', plan: 'Pro', role: 'Owner', status: 'active', provider: 'facebook', joinedAt: '2026-09-14', connectedAccountsCount: 3 },
    { id: 'usr-105', name: 'Vikram Joshi', email: 'vikram@spamsite.xyz', plan: 'Free', role: 'Owner', status: 'suspended', provider: 'email', joinedAt: '2026-10-01', connectedAccountsCount: 0 }
];

export const mockWebhookLogs: WebhookLogEntry[] = [
    { id: 'wh-991', gateway: 'Meta Instagram', eventType: 'messages.received', status: 'success', payloadSnippet: '{"sender":{"id":"7849102"},"message":{"text":"GUIDE"}}', timestamp: '12s ago', durationMs: 42 },
    { id: 'wh-992', gateway: 'Razorpay', eventType: 'subscription.charged', status: 'success', payloadSnippet: '{"subscription_id":"sub_Q10892","amount":249900,"currency":"INR"}', timestamp: '3m ago', durationMs: 110 },
    { id: 'wh-993', gateway: 'PayPal', eventType: 'PAYMENT.SALE.COMPLETED', status: 'success', payloadSnippet: '{"id":"SALE-910283","amount":{"total":"29.00","currency":"USD"}}', timestamp: '18m ago', durationMs: 195 },
    { id: 'wh-994', gateway: 'Meta Instagram', eventType: 'messaging_postbacks', status: 'failed', payloadSnippet: '{"error":"Signature validation failed (HTTP 401)"}', timestamp: '42m ago', durationMs: 15 }
];

export const mockAuditLogs: AuditLogEntry[] = [
    { id: 'aud-01', actor: 'admin@replyflow.test', action: 'impersonate_user', target: 'aanya@studioperfect.in', ip: '103.21.244.12', timestamp: '10m ago' },
    { id: 'aud-02', actor: 'system_cron', action: 'renew_token_reminder', target: 'Workspace Studio Aanya', ip: '127.0.0.1', timestamp: '1h ago' },
    { id: 'aud-03', actor: 'support@replyflow.test', action: 'manual_plan_override', target: 'Workspace #310 (Extended Trial)', ip: '14.139.12.90', timestamp: '3h ago' }
];
