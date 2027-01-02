/** What search engines and shared links need from a story: five yes-or-no checks. */
export const HEADLINE_LENGTH = { min: 25, max: 90 };

export const seoScore = ({ title = '', summary = '', hasImage = false, caption = '', tags = 0 }) => {
    const length = [...title.trim()].length;

    const checks = {
        title: length >= HEADLINE_LENGTH.min && length <= HEADLINE_LENGTH.max,
        summary: summary.trim() !== '',
        image: hasImage,
        caption: hasImage && caption.trim() !== '',
        tags: tags > 0,
    };

    const passed = Object.values(checks).filter(Boolean).length;

    return { checks, passed, level: passed === 5 ? 'good' : passed >= 3 ? 'fair' : 'poor' };
};
