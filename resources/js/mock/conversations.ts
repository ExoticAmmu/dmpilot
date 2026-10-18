export interface ChatMessage {
    id: string;
    sender: 'user' | 'contact' | 'system' | 'agent';
    text: string;
    timestamp: string;
    relativeTime: string;
    flowName?: string;
    status?: 'sent' | 'delivered' | 'read' | 'failed';
    failReason?: string;
    isNote?: boolean;
    noteAuthor?: string;
    mediaUrl?: string;
    mediaType?: 'image' | 'video' | 'reel' | 'story_reply';
    reactions?: string[];
}

export interface Conversation {
    id: string;
    contactId: string;
    contactName: string;
    contactHandle: string;
    contactAvatarColor: string;
    contactInitials: string;
    accountHandle: string;
    status: 'open' | 'pending' | 'snoozed' | 'closed';
    isUnread: boolean;
    needsHuman: boolean;
    automationRunning: boolean;
    activeFlowName?: string;
    assignedTo?: string;
    windowStatus: 'active' | 'expiring' | 'expired'; // active > 6h, expiring < 6h, expired
    windowHoursRemaining: number;
    lastMessageSnippet: string;
    lastMessageTime: string;
    lastMessageRelative: string;
    messages: ChatMessage[];
    tags: string[];
    customFields: Record<string, string>;
}

export const mockConversations: Conversation[] = [
    {
        id: 'conv-01',
        contactId: 'c-001',
        contactName: 'Priya Sharma',
        contactHandle: 'priya_sharma_92',
        contactAvatarColor: 'bg-violet-500',
        contactInitials: 'PS',
        accountHandle: '@aanya.designs',
        status: 'open',
        isUnread: true,
        needsHuman: true,
        automationRunning: false,
        assignedTo: 'Aanya',
        windowStatus: 'active',
        windowHoursRemaining: 23,
        lastMessageSnippet: 'Can someone tell me if custom fitting is available for lehenga #304?',
        lastMessageTime: '2026-10-18T16:15:00Z',
        lastMessageRelative: '24m ago',
        tags: ['VIP', 'Customer'],
        customFields: { Email: 'priya.sharma@gmail.com', City: 'Mumbai', Budget: '₹85,000' },
        messages: [
            {
                id: 'm-01-1',
                sender: 'contact',
                text: 'GUIDE',
                timestamp: '2026-10-18T15:50:00Z',
                relativeTime: '49m ago'
            },
            {
                id: 'm-01-2',
                sender: 'user',
                text: 'Hey Priya! ✨ Thanks for asking for our Festive Bridal Lookbook. You can download the PDF right here: https://replyflow.test/d/festive-bridal-2026.pdf',
                timestamp: '2026-10-18T15:50:05Z',
                relativeTime: '49m ago',
                flowName: 'Comment GUIDE → send PDF',
                status: 'read'
            },
            {
                id: 'm-01-3',
                sender: 'contact',
                text: 'Love the collection! Can someone tell me if custom fitting is available for lehenga #304?',
                timestamp: '2026-10-18T16:15:00Z',
                relativeTime: '24m ago'
            },
            {
                id: 'm-01-4',
                sender: 'agent',
                text: 'VIP customer asking about bespoke measurements. Follow up before 6 PM.',
                timestamp: '2026-10-18T16:16:30Z',
                relativeTime: '23m ago',
                isNote: true,
                noteAuthor: 'Aanya'
            }
        ]
    },
    {
        id: 'conv-02',
        contactId: 'c-005',
        contactName: 'Elena Rostova',
        contactHandle: 'elena_travels',
        contactAvatarColor: 'bg-pink-500',
        contactInitials: 'ER',
        accountHandle: '@aanya.designs',
        status: 'open',
        isUnread: false,
        needsHuman: false,
        automationRunning: false,
        windowStatus: 'expiring',
        windowHoursRemaining: 2,
        lastMessageSnippet: 'Let me know the international shipping rate to Dubai!',
        lastMessageTime: '2026-10-17T18:40:00Z',
        lastMessageRelative: '22h ago',
        tags: ['VIP'],
        customFields: { City: 'Dubai', Interest: 'Resort Wear Luxe' },
        messages: [
            {
                id: 'm-02-1',
                sender: 'contact',
                text: 'Hello! Saw your story reel. Let me know the international shipping rate to Dubai!',
                timestamp: '2026-10-17T18:40:00Z',
                relativeTime: '22h ago'
            }
        ]
    },
    {
        id: 'conv-03',
        contactId: 'c-010',
        contactName: 'Kabir Sengupta',
        contactHandle: 'kabir_sengupta',
        contactAvatarColor: 'bg-cyan-500',
        contactInitials: 'KS',
        accountHandle: '@aanya.shop',
        status: 'open',
        isUnread: true,
        needsHuman: true,
        automationRunning: false,
        assignedTo: 'Karan',
        windowStatus: 'active',
        windowHoursRemaining: 24,
        lastMessageSnippet: 'I was double charged on Razorpay for Order #4829. Payment failed on UPI then succeeded.',
        lastMessageTime: '2026-10-18T16:20:00Z',
        lastMessageRelative: '19m ago',
        tags: ['Support'],
        customFields: { Email: 'kabir.sengupta@kolkata.ac.in', City: 'Kolkata' },
        messages: [
            {
                id: 'm-03-1',
                sender: 'contact',
                text: 'I was double charged on Razorpay for Order #4829. Payment failed on UPI then succeeded.',
                timestamp: '2026-10-18T16:20:00Z',
                relativeTime: '19m ago'
            }
        ]
    },
    {
        id: 'conv-04',
        contactId: 'c-008',
        contactName: 'Liam Miller',
        contactHandle: 'liam.m.creative',
        contactAvatarColor: 'bg-teal-500',
        contactInitials: 'LM',
        accountHandle: '@aanya.designs',
        status: 'closed',
        isUnread: false,
        needsHuman: false,
        automationRunning: false,
        windowStatus: 'expired',
        windowHoursRemaining: 0,
        lastMessageSnippet: 'Thanks, talk later.',
        lastMessageTime: '2026-10-13T14:20:00Z',
        lastMessageRelative: '5d ago',
        tags: ['Lead'],
        customFields: { City: 'London' },
        messages: [
            {
                id: 'm-04-1',
                sender: 'contact',
                text: 'Thanks, talk later.',
                timestamp: '2026-10-13T14:20:00Z',
                relativeTime: '5d ago'
            }
        ]
    },
    {
        id: 'conv-05',
        contactId: 'c-002',
        contactName: 'Rohan Mehta',
        contactHandle: 'rohanmehta_arch',
        contactAvatarColor: 'bg-sky-500',
        contactInitials: 'RM',
        accountHandle: '@aanya.designs',
        status: 'open',
        isUnread: false,
        needsHuman: false,
        automationRunning: true,
        activeFlowName: 'Price enquiry',
        windowStatus: 'active',
        windowHoursRemaining: 23,
        lastMessageSnippet: 'Please select your studio floor size: [Small / Medium / Large]',
        lastMessageTime: '2026-10-18T15:31:00Z',
        lastMessageRelative: '1h ago',
        tags: ['Lead'],
        customFields: { City: 'Bengaluru', Budget: '₹1,50,000' },
        messages: [
            {
                id: 'm-05-1',
                sender: 'contact',
                text: 'Hi, what are your charges for full design studio kits?',
                timestamp: '2026-10-18T15:30:00Z',
                relativeTime: '1h ago'
            },
            {
                id: 'm-05-2',
                sender: 'user',
                text: 'Hey Rohan! Here are our commercial kits. Please select your studio floor size below:',
                timestamp: '2026-10-18T15:31:00Z',
                relativeTime: '1h ago',
                flowName: 'Price enquiry',
                status: 'delivered'
            }
        ]
    },
    {
        id: 'conv-06',
        contactId: 'c-004',
        contactName: 'Aarav Patel',
        contactHandle: 'aarav.creator',
        contactAvatarColor: 'bg-amber-500',
        contactInitials: 'AP',
        accountHandle: '@aanya.shop',
        status: 'open',
        isUnread: false,
        needsHuman: false,
        automationRunning: false,
        windowStatus: 'active',
        windowHoursRemaining: 19,
        lastMessageSnippet: 'Message send failed: Meta Graph API 24h standard messaging limit rate exceeded.',
        lastMessageTime: '2026-10-18T11:20:00Z',
        lastMessageRelative: '5h ago',
        tags: ['Lead', 'Support'],
        customFields: { City: 'Ahmedabad' },
        messages: [
            {
                id: 'm-06-1',
                sender: 'contact',
                text: 'Do you ship bulk tees to Gujarat?',
                timestamp: '2026-10-18T11:15:00Z',
                relativeTime: '5h ago'
            },
            {
                id: 'm-06-2',
                sender: 'user',
                text: 'Yes! We ship all across India with expedited logistics.',
                timestamp: '2026-10-18T11:20:00Z',
                relativeTime: '5h ago',
                status: 'failed',
                failReason: 'Meta Graph API error (100): Rate limit reached or webhook delivery delay.'
            }
        ]
    },
    // Remaining 19 conversations to fulfill 25 conversations spec
    ...Array.from({ length: 19 }, (_, i) => {
        const idNum = i + 7;
        const names = ['Meera Rao', 'Marcus Dubois', 'Tanvi Singhal', 'Aditya Reddy', 'Chloe Kowalski', 'Zain Ansari', 'Ishaan Deshmukh', 'Shreya Menon', 'Lucas Schmidt', 'Pooja Bose', 'Rishi Chopra', 'Kavita Wong', 'Simran Bhatia', 'Rahul Joshi', 'Zara Mirza', 'Arjun Jadhav', 'Maya Saxena', 'Nikhil Trivedi', 'Fatima Sheikh'];
        const handles = ['meera_r', 'marcus_d', 'tanvi_s', 'aditya_reddy', 'chloe_k', 'zain_ansari', 'ishaan_d', 'shreya_m', 'lucas_s', 'pooja_b', 'rishi_c', 'kavita_w', 'simran_b', 'rahul_j', 'zara_m', 'arjun_j', 'maya_s', 'nikhil_t', 'fatima_s'];
        const name = names[i];
        const handle = handles[i];
        const isExpiring = i % 5 === 0;
        const isExpired = i % 7 === 0;
        const windowStatus = isExpired ? 'expired' as const : isExpiring ? 'expiring' as const : 'active' as const;
        const hours = isExpired ? 0 : isExpiring ? 3 : 18;

        return {
            id: `conv-${String(idNum).padStart(2, '0')}`,
            contactId: `c-${String(idNum + 10).padStart(3, '0')}`,
            contactName: name,
            contactHandle: handle,
            contactAvatarColor: ['bg-violet-500', 'bg-emerald-500', 'bg-rose-500', 'bg-sky-500', 'bg-amber-500'][i % 5],
            contactInitials: name.split(' ').map(n => n[0]).join(''),
            accountHandle: i % 2 === 0 ? '@aanya.designs' : '@aanya.shop',
            status: (i % 6 === 0 ? 'closed' : i % 4 === 0 ? 'pending' : 'open') as 'open' | 'pending' | 'closed',
            isUnread: i % 3 === 0,
            needsHuman: i % 4 === 0,
            automationRunning: i % 2 === 0,
            activeFlowName: i % 2 === 0 ? 'Welcome message' : undefined,
            assignedTo: i % 3 === 0 ? 'Aanya' : undefined,
            windowStatus,
            windowHoursRemaining: hours,
            lastMessageSnippet: `Hey! Thanks for getting back. I'd love more details about your latest drop.`,
            lastMessageTime: `2026-10-18T${String(14 - (i % 6)).padStart(2, '0')}:00:00Z`,
            lastMessageRelative: `${(i % 5) + 1}h ago`,
            tags: i % 2 === 0 ? ['Lead'] : ['Customer'],
            customFields: { City: 'Mumbai' },
            messages: [
                {
                    id: `m-${idNum}-1`,
                    sender: 'contact' as const,
                    text: `Hey! Thanks for getting back. I'd love more details about your latest drop.`,
                    timestamp: `2026-10-18T${String(14 - (i % 6)).padStart(2, '0')}:00:00Z`,
                    relativeTime: `${(i % 5) + 1}h ago`
                }
            ]
        };
    })
];
