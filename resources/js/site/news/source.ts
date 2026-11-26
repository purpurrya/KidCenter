export function newsHref(slug: string) {
    return `/news/${encodeURIComponent(slug)}`;
}

export function newsDate(value: string) {
    return new Intl.DateTimeFormat('ru-RU', {
        day: 'numeric',
        month: 'long',
        year: 'numeric',
        timeZone: 'Asia/Vladivostok',
    })
        .format(new Date(value))
        .replace(/\s+г\.$/u, '');
}
