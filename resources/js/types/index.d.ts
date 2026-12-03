export interface Link {
    title: string;
    href: string;
}

export interface Seo {
    title: string;
    description: string | null;
    keywords: string | null;
    image: string | null;
    canonical: string;
}

export interface SectionPage {
    title: string;
    lead: string | null;
    body: string | null;
    image: string | null;
}

export interface Layout {
    site: {
        name: string;
        email: string | null;
        address: string | null;
        venue: string | null;
        floor: string | null;
        workingDays: string | null;
        workingHours: string | null;
        legalInfo: string | null;
        bookingUrl: string | null;
        privacyUrl: string | null;
        routeUrl: string | null;
        coordinates: [number, number] | null;
        mapZoom: number;
    };
    phones: { number: string; label: string | null; href: string }[];
    messengers: { type: 'max' | 'telegram' | 'whatsapp' | 'vk'; label: string; href: string }[];
    footer: {
        pages: Link[];
        documents: Link[];
    };
}

export interface Ticket {
    id: number;
    variant: 'weekday' | 'weekend' | 'evening';
    title: string;
    days: string | null;
    price: string;
    unit: string;
    features: string[];
    bookingUrl: string | null;
}

export interface Service {
    id: string;
    type: 'room' | 'quest' | 'package' | 'animator';
    title: string;
    description: string | null;
    price: number;
    priceUnit: string | null;
    facts: { icon: 'cakeFill' | 'timerFill' | 'usersFill'; text: string }[];
    activities: string[];
    included: { title: string; details: string }[];
    tone: 'red' | 'gold' | 'teal' | null;
    image: string | null;
    imageAlt: string;
    bookingUrl: string | null;
}

export interface Attraction {
    id: string;
    group: 'younger' | 'older';
    title: string;
    age: string;
    image: string | null;
}

export interface Faq {
    question: string;
    answer: string;
}

export interface MenuCategory {
    id: string;
    title: string;
    products: {
        id: string;
        title: string;
        description: string | null;
        size: string | null;
        unitPrice: number | null;
        image: string | null;
        available: boolean;
    }[];
}

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            layout: Layout;
            showNewsNavigation: boolean;
            customer: {
                phone: string;
                name: string | null;
                email: string | null;
                children: { id: number; name: string }[];
            } | null;
            flash: {
                contactRequestSent: boolean;
                loginCodeSent: string | null;
                bookingRequestSent: number | null;
            };
        };
    }
}
