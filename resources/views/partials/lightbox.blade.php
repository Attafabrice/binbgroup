{{-- Bouton remonter --}}
<a href="#accueil" class="back-to-top" aria-label="Revenir en haut de la page">
    <svg class="icon"><use href="#icon-arrow-up"/></svg>
</a>
{{-- Bouton Facebook --}}
<a href="https://www.facebook.com/bintou.ballo.7359" class="social-float" target="_blank" rel="noopener noreferrer"
    aria-label="Suivez BinB' group sur Facebook">
    <svg viewBox="0 0 320 512" width="20" height="20" fill="currentColor" aria-hidden="true">
        <path d="M279.14 288l14.22-92.66h-88.91v-60.13c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S260.43 0 225.36 0c-73.22 0-121.08 44.38-121.08 124.72v70.62H22.89V288h81.39v224h100.17V288z"/>
    </svg>
</a>

<!-- Visionneuse d'images -->
<dialog class="lightbox" id="lightbox" aria-label="Visionneuse d'images">
    <button class="lightbox-btn lightbox-close" type="button" aria-label="Fermer">
        <svg class="icon"><use href="#icon-close"/></svg>
    </button>
    <button class="lightbox-btn lightbox-prev" type="button" aria-label="Image précédente">
        <svg class="icon"><use href="#icon-chevron-left"/></svg>
    </button>
    <figure>
        <img class="lightbox-image" src="" alt="">
        <figcaption class="lightbox-caption"></figcaption>
    </figure>
    <button class="lightbox-btn lightbox-next" type="button" aria-label="Image suivante">
        <svg class="icon"><use href="#icon-chevron-right"/></svg>
    </button>
</dialog>
