import React from 'react';
import { createRoot } from 'react-dom/client';
import TestimonialGlobe, { type GlobeTestimonial } from './Components/TestimonialGlobe';

// Mounts the testimonial globe wherever a page renders the placeholder.
document.querySelectorAll<HTMLElement>('[data-testimonial-globe]').forEach((el) => {
    const items: GlobeTestimonial[] = JSON.parse(el.dataset.items || '[]');
    if (!items.length) return;
    createRoot(el).render(
        <TestimonialGlobe
            items={items}
            eyebrow={el.dataset.eyebrow}
            heading={el.dataset.heading}
            autoplay
            autoRotate={false}
            interval={6000}
        />
    );
});
