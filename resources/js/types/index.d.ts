export interface Link {
    title: string;
    href: string;
}

export interface Seo {
    title: string;
    description: string | null;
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
        tagline: string | null;
        email: string | null;
        address: string | null;
        workingHours: string | null;
        legalInfo: string | null;
        accountUrl: string | null;
        privacyUrl: string | null;
    };
    phones: { number: string; label: string | null; href: string }[];
    messengers: { type: 'max' | 'telegram' | 'whatsapp' | 'vk'; label: string; href: string }[];
    menu: Link[];
    footer: {
        pages: Link[];
        documents: Link[];
    };
}

export interface Zone {
    id: number;
    slug: string;
    name: string;
    age: string;
    ageFrom: number;
    ageTo: number;
    summary: string | null;
    description: string | null;
    image: string | null;
}

export interface PartyOffer {
    id: number;
    title: string;
    description: string | null;
    priceFrom: number | null;
    image: string | null;
    buttonLabel: string;
    bookingUrl: string | null;
}

export interface MenuCategory {
    id: number;
    name: string;
    items: {
        id: number;
        name: string;
        description: string | null;
        weight: string | null;
        price: number | null;
        image: string | null;
        available: boolean;
    }[];
}

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            layout: Layout;
            flash: {
                contactRequestSent: boolean;
            };
        };
    }
}
