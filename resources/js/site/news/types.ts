export interface NewsCardData {
    slug: string;
    title: string;
    excerpt: string;
    image: string | null;
    imageAlt: string;
    publishedAt: string;
}

export interface NewsArticleData extends NewsCardData {
    // Trusted HTML, prepared by the publishing backend.
    body: string;
}
