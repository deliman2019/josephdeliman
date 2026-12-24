/**
 * COA gallery: open a lab report full size in the #coa-viewer dialog and step through the rest.
 */
function initCoaViewer() {
    const viewer = document.getElementById('coa-viewer');

    if (!viewer) {
        return;
    }

    const links = [...document.querySelectorAll('[data-coa-open]')];
    const image = viewer.querySelector('[data-coa-image]');
    const caption = viewer.querySelector('[data-coa-caption]');
    const counter = viewer.querySelector('[data-coa-counter]');
    let current = 0;

    const show = (index) => {
        current = (index + links.length) % links.length;
        const link = links[current];
        image.src = link.href;
        image.alt = link.dataset.caption;
        caption.textContent = link.dataset.caption;
        counter.textContent = `${current + 1} of ${links.length}`;
    };

    links.forEach((link, index) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            show(index);
            viewer.showModal();
        });
    });

    viewer.querySelectorAll('[data-coa-step]').forEach((button) => {
        button.addEventListener('click', () => show(current + Number(button.dataset.coaStep)));
    });

    viewer.querySelector('[data-coa-close]').addEventListener('click', () => viewer.close());

    viewer.addEventListener('click', (event) => {
        if (event.target === viewer || event.target === viewer.firstElementChild) {
            viewer.close();
        }
    });

    viewer.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            show(current - 1);
        } else if (event.key === 'ArrowRight') {
            show(current + 1);
        }
    });
}

initCoaViewer();
