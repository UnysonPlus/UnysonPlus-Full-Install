<?php if ( ! defined( 'FW' ) ) {
    die( 'Forbidden' );
}

$cfg = array();

$cfg['page_builder'] = array(
    'title'       => __( 'Icon Box', 'fw' ),
    'description' => __( 'Add an Icon Box', 'fw' ),
    'tab'         => __( 'Content Elements', 'fw' ),

    'title_template' => '
        {{ if ( o ) { }}
            <div style="margin-top:.5rem; display:flex; align-items:center; flex-wrap:wrap; gap:4px;">

                {{ if ( o["icon"] && o["icon"]["type"] === "custom-upload" && o["icon"]["url"] ) { }}
                    <img src="{{= o["icon"]["url"] }}" style="max-width:32px; vertical-align:middle; margin-right:8px;">
                {{ } else if ( o["icon"] && o["icon"]["type"] === "icon-font" && o["icon"]["icon-class"] ) { }}
                    <i class="{{= o["icon"]["icon-class"] }}" style="margin-right:8px;"></i>
                {{ } }}

                {{ if ( o["title"] ) { }}
                    <strong>{{= o["title"] }}</strong>
                {{ } }}

                {{ if ( o["content"] ) { }}
                    <div style="opacity:.7; font-size:12px; margin-top:4px; width:100%;">
                        {{= o["content"] }}
                    </div>
                {{ } }}

                {{ if ( !(o["icon"] && (o["icon"]["type"] === "custom-upload" && o["icon"]["url"] || o["icon"]["type"] === "icon-font" && o["icon"]["icon-class"])) && !o["title"] && !o["content"] ) { }}
                    <em>No content set</em>
                {{ } }}
            </div>
        {{ } }}
    ',
);
