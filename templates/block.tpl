{**
 * plugins/generic/hera/templates/block.tpl
 *
 * Copyright 2024
 * Portal de Revistas de la Universidad Nacional de La Plata
 * https://revistas.unlp.edu.ar 
 * https://sedici.unlp.edu.ar
 *
 * @author quedaporhacer
 *}

<div class="pkp_block block_hera">
    <div class="title">
        <span>{translate key="plugins.generic.hera.blockTitle" default="Métricas de la revista"}</span>
    </div>

    <div class="content" style="text-align: center; padding: 15px 5px;">
        <script type='text/javascript' src='https://hera.sedici.unlp.edu.ar/conector/built.min.js'></script>
        
        <div class="hera_widget_container" style="margin-bottom: 10px;">
            <span class="HeraConnector" issn="{$issn}" data-style="small_circle"></span>
        </div>
        
        <small style="display: block; color: #555; font-size: 0.85em; margin-top: 8px; line-height: 1.3;">
            Evaluación y visibilidad en Hera <br>
            <span style="font-size: 0.9em; color: #777;">ISSN: {$issn}</span>
        </small>
    </div>
</div>