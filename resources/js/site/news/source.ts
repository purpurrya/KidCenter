import type { NewsCardData } from './types';

import { mockNews } from './mockNews';

export function newsList(news: NewsCardData[] | undefined, preview = false) {
    return news ?? (preview ? mockNews : []);
}

export function newsHref(slug: string) {
    return `/news/${encodeURIComponent(slug)}`;
}

export function newsDate(value: string) {
    return new Intl.DateTimeFormat('ru-RU', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        timeZone: 'UTC',
    })
        .format(new Date(value))
        .replace(/\s+г\.$/u, '');
}

export function mockArticle(slug?: string, preview = false) {
    return preview ? mockNews.find((item) => item.slug === slug) : undefined;
}
