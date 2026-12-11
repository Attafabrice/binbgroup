@props(['items' => []])

<nav aria-label="Fil d'Ariane" style="margin-bottom: 1.5rem;">
    <ol style="
        display: inline-flex; 
        flex-wrap: wrap; 
        align-items: center; 
        gap: 0.25rem; 
        list-style: none; 
        margin: 0; 
        padding: 0.4rem 0.75rem; 
        font-size: 0.85rem;
        background-color: #f8fafc;
        border: 1px solid var(--c-border, #e2e6ec);
        border-radius: 50px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.02);
    ">
        @foreach ($items as $item)
            <li style="display: flex; align-items: center; gap: 0.25rem;">
                
                {{-- Séparateur (Chevron) sauf pour le premier --}}
                @unless ($loop->first)
                    <i class="fas fa-chevron-right" aria-hidden="true" style="font-size: 0.6rem; color: #94a3b8; margin: 0 0.25rem;"></i>
                @endunless

                {{-- Lien (pour les pages précédentes) --}}
                @if (! $loop->last && isset($item['url']))
                    <a href="{{ $item['url'] }}" style="
                        color: var(--c-muted, #64748b); 
                        text-decoration: none; 
                        display: inline-flex;
                        align-items: center;
                        padding: 0.25rem 0.6rem;
                        border-radius: 50px;
                        transition: all 0.2s ease-in-out;
                        font-weight: 500;
                    " 
                    onmouseover="this.style.backgroundColor='#e2e8f0'; this.style.color='var(--c-primary, #0f172a)';" 
                    onmouseout="this.style.backgroundColor='transparent'; this.style.color='var(--c-muted, #64748b)';">
                        
                        @isset($item['icon'])
                            <i class="fas {{ $item['icon'] }}" aria-hidden="true" style="margin-right: 0.35rem; font-size: 0.8rem; opacity: 0.8;"></i>
                        @endisset
                        
                        {{ $item['label'] }}
                    </a>
                
                {{-- Page actuelle (Texte simple, en gras) --}}
                @else
                    <span aria-current="page" style="
                        color: var(--c-text, #0f172a); 
                        font-weight: 600; 
                        padding: 0.25rem 0.6rem;
                        display: inline-flex;
                        align-items: center;
                    ">
                        @isset($item['icon'])
                            <i class="fas {{ $item['icon'] }}" aria-hidden="true" style="margin-right: 0.35rem; font-size: 0.8rem; color: var(--c-primary, #2563eb);"></i>
                        @endisset
                        {{ $item['label'] }}
                    </span>
                @endif
                
            </li>
        @endforeach
    </ol>
</nav>