export interface DailyMetric {
    date: string;
    messagesIn: number;
    messagesOut: number;
    newContacts: number;
    flowTriggers: number;
    humanHandoffs: number;
}

export interface HeatmapCell {
    day: string; // Mon, Tue, etc.
    hour: number; // 0 to 23
    value: number;
}

export const mockDailyMetrics: DailyMetric[] = Array.from({ length: 30 }, (_, i) => {
    const day = 30 - i;
    const dateStr = `2026-10-${String(Math.max(1, 18 - (29 - i))).padStart(2, '0')}`;
    const baseIn = 60 + Math.floor(Math.sin(i * 0.4) * 25) + (i % 7 === 0 ? 40 : 10);
    const baseOut = Math.floor(baseIn * 1.8);
    const newContacts = 12 + Math.floor(Math.sin(i * 0.3) * 6) + (i % 5 === 0 ? 8 : 2);
    const flowTriggers = Math.floor(baseIn * 0.85);
    const humanHandoffs = Math.max(1, Math.floor(baseIn * 0.08));

    return {
        date: dateStr,
        messagesIn: baseIn,
        messagesOut: baseOut,
        newContacts,
        flowTriggers,
        humanHandoffs
    };
});

export const mockAnalyticsSummary = {
    totalMessages: 4328,
    totalMessagesDelta: '+18.4%',
    newContacts: 384,
    newContactsDelta: '+24.1%',
    automationRate: '92.6%',
    automationRateDelta: '+3.2%',
    avgResponseTime: '1.2s',
    avgResponseTimeDelta: '-0.4s',
    topFlows: [
        { id: 'flow-01', name: 'Comment GUIDE → send PDF', runs: 1420, completed: '88.4%', handoffs: 14 },
        { id: 'flow-04', name: 'Giveaway entry & Story share', runs: 960, completed: '91.5%', handoffs: 8 },
        { id: 'flow-02', name: 'Welcome message & Menu', runs: 840, completed: '94.2%', handoffs: 22 },
        { id: 'flow-03', name: 'Price enquiry & Catalog', runs: 512, completed: '79.8%', handoffs: 38 }
    ],
    topKeywords: [
        { keyword: 'GUIDE', count: 1240, flow: 'Comment GUIDE → send PDF' },
        { keyword: 'FESTIVE', count: 880, flow: 'Giveaway entry' },
        { keyword: 'PRICE', count: 480, flow: 'Price enquiry' },
        { keyword: 'ORDER', count: 320, flow: 'Order status check' },
        { keyword: 'CATALOG', count: 290, flow: 'Welcome message' }
    ]
};
