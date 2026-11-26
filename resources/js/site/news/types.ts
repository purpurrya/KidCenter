export interface NewsCardData {
    slug: string;
    title: string;
    image: string | null;
    imageAlt: string;
    publishedAt: string;
}

export interface NewsArticleData extends NewsCardData {
    body: string;
}
