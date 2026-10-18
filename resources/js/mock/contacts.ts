export interface Contact {
    id: string;
    name: string;
    handle: string;
    avatarColor: string;
    initials: string;
    tags: string[];
    status: 'subscribed' | 'unsubscribed';
    assignedAgent?: string;
    lastInteraction: string;
    lastInteractionTime: string;
    windowExpiresAt?: string;
    customFields: {
        email?: string;
        phone?: string;
        city?: string;
        interest?: string;
        budget?: string;
        [key: string]: string | undefined;
    };
}

export const mockContacts: Contact[] = [
    {
        id: 'c-001',
        name: 'Priya Sharma',
        handle: 'priya_sharma_92',
        avatarColor: 'bg-violet-500',
        initials: 'PS',
        tags: ['VIP', 'Customer'],
        status: 'subscribed',
        assignedAgent: 'Aanya',
        lastInteraction: '24m ago',
        lastInteractionTime: '2026-10-18T16:15:00Z',
        windowExpiresAt: '2026-10-19T16:15:00Z',
        customFields: { email: 'priya.sharma@gmail.com', phone: '+91 98201 44552', city: 'Mumbai', interest: 'Bridal Lehenga', budget: '₹85,000' }
    },
    {
        id: 'c-002',
        name: 'Rohan Mehta',
        handle: 'rohanmehta_arch',
        avatarColor: 'bg-sky-500',
        initials: 'RM',
        tags: ['Lead'],
        status: 'subscribed',
        lastInteraction: '1h ago',
        lastInteractionTime: '2026-10-18T15:30:00Z',
        windowExpiresAt: '2026-10-19T15:30:00Z',
        customFields: { email: 'rohan@mehtadesign.in', phone: '+91 98402 11988', city: 'Bengaluru', interest: 'Minimalist Studio Set', budget: '₹1,50,000' }
    },
    {
        id: 'c-003',
        name: 'Sophie Laurent',
        handle: 'sophie.in.paris',
        avatarColor: 'bg-emerald-500',
        initials: 'SL',
        tags: ['Customer', 'Giveaway'],
        status: 'subscribed',
        assignedAgent: 'Karan',
        lastInteraction: '3h ago',
        lastInteractionTime: '2026-10-18T13:40:00Z',
        windowExpiresAt: '2026-10-19T13:40:00Z',
        customFields: { email: 'sophie.laurent@paris.fr', city: 'Paris', interest: 'Silk Scarves Collection', budget: '$220' }
    },
    {
        id: 'c-004',
        name: 'Aarav Patel',
        handle: 'aarav.creator',
        avatarColor: 'bg-amber-500',
        initials: 'AP',
        tags: ['Lead', 'Support'],
        status: 'subscribed',
        lastInteraction: '5h ago',
        lastInteractionTime: '2026-10-18T11:20:00Z',
        windowExpiresAt: '2026-10-19T11:20:00Z',
        customFields: { email: 'aarav@creatorhub.co', phone: '+91 97112 33412', city: 'Ahmedabad', interest: 'Custom Creator Merch', budget: '₹40,000' }
    },
    {
        id: 'c-005',
        name: 'Elena Rostova',
        handle: 'elena_travels',
        avatarColor: 'bg-pink-500',
        initials: 'ER',
        tags: ['VIP'],
        status: 'subscribed',
        lastInteraction: '22h ago',
        lastInteractionTime: '2026-10-17T18:40:00Z',
        windowExpiresAt: '2026-10-18T18:40:00Z', // expiring soon (~2h)
        customFields: { email: 'elena@rostova.travel', city: 'Dubai', interest: 'Resort Wear Luxe', budget: '$1,200' }
    },
    {
        id: 'c-006',
        name: 'Devansh Verma',
        handle: 'devansh_v',
        avatarColor: 'bg-indigo-500',
        initials: 'DV',
        tags: ['Lead'],
        status: 'subscribed',
        lastInteraction: '2d ago',
        lastInteractionTime: '2026-10-16T12:00:00Z',
        customFields: { city: 'New Delhi', interest: 'Festive Kurta Set', budget: '₹12,000' }
    },
    {
        id: 'c-007',
        name: 'Ananya Iyer',
        handle: 'ananya.iyer.art',
        avatarColor: 'bg-rose-500',
        initials: 'AI',
        tags: ['Customer', 'VIP'],
        status: 'subscribed',
        assignedAgent: 'Aanya',
        lastInteraction: '3d ago',
        lastInteractionTime: '2026-10-15T09:10:00Z',
        customFields: { email: 'ananya@iyerart.com', phone: '+91 99008 77654', city: 'Chennai', interest: 'Handwoven Sarees', budget: '₹65,000' }
    },
    {
        id: 'c-008',
        name: 'Liam Miller',
        handle: 'liam.m.creative',
        avatarColor: 'bg-teal-500',
        initials: 'LM',
        tags: ['Lead'],
        status: 'unsubscribed',
        lastInteraction: '5d ago',
        lastInteractionTime: '2026-10-13T14:20:00Z',
        customFields: { email: 'liam@millerstudio.co.uk', city: 'London', interest: 'Bespoke Jacket', budget: '$450' }
    },
    {
        id: 'c-009',
        name: 'Neha Chawla',
        handle: 'neha_chawla_fit',
        avatarColor: 'bg-fuchsia-500',
        initials: 'NC',
        tags: ['Giveaway', 'Lead'],
        status: 'subscribed',
        lastInteraction: '6h ago',
        lastInteractionTime: '2026-10-18T10:30:00Z',
        windowExpiresAt: '2026-10-19T10:30:00Z',
        customFields: { email: 'neha@chawlafitness.in', city: 'Pune', interest: 'Activewear Drop', budget: '₹8,500' }
    },
    {
        id: 'c-010',
        name: 'Kabir Sengupta',
        handle: 'kabir_sengupta',
        avatarColor: 'bg-cyan-500',
        initials: 'KS',
        tags: ['Support'],
        status: 'subscribed',
        assignedAgent: 'Karan',
        lastInteraction: '20m ago',
        lastInteractionTime: '2026-10-18T16:20:00Z',
        windowExpiresAt: '2026-10-19T16:20:00Z',
        customFields: { email: 'kabir.sengupta@kolkata.ac.in', phone: '+91 94331 88920', city: 'Kolkata', interest: 'Order #4829 Exchange', budget: '₹15,000' }
    },
    // Generate additional realistic contacts to meet the 60+ spec
    ...Array.from({ length: 52 }, (_, i) => {
        const idNum = i + 11;
        const firstNames = ['Vikram', 'Tanvi', 'Marcus', 'Meera', 'Aditya', 'Chloe', 'Zain', 'Ishaan', 'Farhan', 'Shreya', 'Lucas', 'Pooja', 'Rishi', 'Kavita', 'Ethan', 'Bhavna', 'Simran', 'Rahul', 'Zara', 'Arjun', 'Maya', 'Nikhil', 'Deepa', 'Siddharth', 'Fatima', 'Gaurav'];
        const lastNames = ['Kapoor', 'Rao', 'Dubois', 'Reddy', 'Singhal', 'Kowalski', 'Ansari', 'Deshmukh', 'Khan', 'Menon', 'Schmidt', 'Bose', 'Nair', 'Chopra', 'Wong', 'Bhatia', 'Joshi', 'Aggarwal', 'Mirza', 'Jadhav', 'Saxena', 'Trivedi', 'Gupta', 'Pathak', 'Sheikh', 'Malhotra'];
        const cities = ['Mumbai', 'Delhi', 'Bengaluru', 'Hyderabad', 'New York', 'Dubai', 'Sydney', 'Jaipur', 'Toronto', 'Singapore', 'Kochi', 'Chandigarh'];
        const tagPool = ['Lead', 'Customer', 'VIP', 'Giveaway', 'Support'];
        const interests = ['Summer Capsule', 'Editorial Lookbook', 'Accessories Combo', 'Bridal Consultation', 'Daily Casuals', 'Handmade Jewelry'];
        const colors = ['bg-violet-500', 'bg-sky-500', 'bg-emerald-500', 'bg-amber-500', 'bg-rose-500', 'bg-teal-500', 'bg-indigo-500', 'bg-pink-500'];

        const first = firstNames[i % firstNames.length];
        const last = lastNames[(i * 3) % lastNames.length];
        const name = `${first} ${last}`;
        const handle = `${first.toLowerCase()}_${last.toLowerCase()}${idNum}`;
        const color = colors[i % colors.length];
        const city = cities[i % cities.length];
        const tagCount = (i % 3) + 1;
        const selectedTags = tagPool.slice(i % 3, (i % 3) + tagCount);

        return {
            id: `c-${String(idNum).padStart(3, '0')}`,
            name,
            handle,
            avatarColor: color,
            initials: `${first[0]}${last[0]}`,
            tags: selectedTags,
            status: i % 15 === 0 ? 'unsubscribed' as const : 'subscribed' as const,
            assignedAgent: i % 4 === 0 ? 'Aanya' : i % 5 === 0 ? 'Karan' : undefined,
            lastInteraction: `${(i % 6) + 1}d ago`,
            lastInteractionTime: `2026-10-${String(Math.max(1, 18 - (i % 7))).padStart(2, '0')}T10:00:00Z`,
            customFields: {
                email: `${handle}@example.com`,
                phone: `+91 98${(10000000 + i * 34211).toString().slice(0, 8)}`,
                city,
                interest: interests[i % interests.length],
                budget: i % 2 === 0 ? `₹${(15 + (i * 2))},000` : `$${150 + i * 15}`
            }
        };
    })
];
