/** The photos of an album, in the order readers see them. */
export default (photos) => {
    let key = 0;

    return {
        photos: photos.map((photo) => ({ ...photo, key: key++ })),

        receive({ target, media }) {
            if (target === 'gallery') {
                this.photos.push({ media: media.id, thumb: media.thumb, caption: media.alt ?? '', key: key++ });
            }
        },

        move(index, step) {
            const [photo] = this.photos.splice(index, 1);
            this.photos.splice(index + step, 0, photo);
        },
    };
};
