{**
 * plugins/generic/hera/templates/badges.tpl
 *
 * Copyright 2024
 * Portal de Revistas de la Universidad Nacional de La Plata
 * https://revistas.unlp.edu.ar 
 * https://sedici.unlp.edu.ar
 *
 * @author quedaporhacer
 *}

{if $doi && $showHeraArticle == "true"}
    <div class="item hera_article_metrics" style="margin-top: 25px; padding-top: 15px; border-top: 1px solid #ddd;">
        
        {* Título corregido: Ahora con el color gris característico de los metadatos de OJS *}
        <h3 class="label" style="font-size: 1em; font-weight: 600; color: #777; margin-bottom: 12px; letter-spacing: 0.5px;">
            {translate key="plugins.generic.hera.articleTitle" default="Métricas del artículo"}
        </h3>
        
        <div class="value" style="display: flex; flex-direction: column; align-items: flex-start; gap: 8px;">
            <script type='text/javascript' src='https://hera.sedici.unlp.edu.ar/conector/built.min.js'></script>
            
            <div class="hera_badge_wrapper" style="padding: 5px 0;">
                <span class="HeraConnector" doi="{$doi}" data-style="small_circle"></span>
            </div>
            
            <small style="color: #888; font-size: 0.82em; margin-top: 4px;">
                Identificador evaluado: <span style="font-family: monospace; color: #666;">{$doi}</span>
            </small>
        </div>
        
    </div>
{/if}