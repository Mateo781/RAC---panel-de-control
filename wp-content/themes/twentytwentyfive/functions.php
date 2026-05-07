<?php
/**
 * Twenty Twenty-Five functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package WordPress
 * @subpackage Twenty_Twenty_Five
 * @since Twenty Twenty-Five 1.0
 */

// Adds theme support for post formats.
if ( ! function_exists( 'twentytwentyfive_post_format_setup' ) ) :
	/**
	 * Adds theme support for post formats.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_post_format_setup() {
		add_theme_support( 'post-formats', array( 'aside', 'audio', 'chat', 'gallery', 'image', 'link', 'quote', 'status', 'video' ) );
	}
endif;
add_action( 'after_setup_theme', 'twentytwentyfive_post_format_setup' );

// Enqueues editor-style.css in the editors.
if ( ! function_exists( 'twentytwentyfive_editor_style' ) ) :
	/**
	 * Enqueues editor-style.css in the editors.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_editor_style() {
		add_editor_style( 'assets/css/editor-style.css' );
	}
endif;
add_action( 'after_setup_theme', 'twentytwentyfive_editor_style' );

// Enqueues the theme stylesheet on the front.
if ( ! function_exists( 'twentytwentyfive_enqueue_styles' ) ) :
	/**
	 * Enqueues the theme stylesheet on the front.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_enqueue_styles() {
		$suffix = SCRIPT_DEBUG ? '' : '.min';
		$src    = 'style' . $suffix . '.css';

		wp_enqueue_style(
			'twentytwentyfive-style',
			get_parent_theme_file_uri( $src ),
			array(),
			wp_get_theme()->get( 'Version' )
		);
		wp_style_add_data(
			'twentytwentyfive-style',
			'path',
			get_parent_theme_file_path( $src )
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'twentytwentyfive_enqueue_styles' );

// Registers custom block styles.
if ( ! function_exists( 'twentytwentyfive_block_styles' ) ) :
	/**
	 * Registers custom block styles.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_block_styles() {
		register_block_style(
			'core/list',
			array(
				'name'         => 'checkmark-list',
				'label'        => __( 'Checkmark', 'twentytwentyfive' ),
				'inline_style' => '
				ul.is-style-checkmark-list {
					list-style-type: "\2713";
				}

				ul.is-style-checkmark-list li {
					padding-inline-start: 1ch;
				}',
			)
		);
	}
endif;
add_action( 'init', 'twentytwentyfive_block_styles' );

// Registers pattern categories.
if ( ! function_exists( 'twentytwentyfive_pattern_categories' ) ) :
	/**
	 * Registers pattern categories.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_pattern_categories() {

		register_block_pattern_category(
			'twentytwentyfive_page',
			array(
				'label'       => __( 'Pages', 'twentytwentyfive' ),
				'description' => __( 'A collection of full page layouts.', 'twentytwentyfive' ),
			)
		);

		register_block_pattern_category(
			'twentytwentyfive_post-format',
			array(
				'label'       => __( 'Post formats', 'twentytwentyfive' ),
				'description' => __( 'A collection of post format patterns.', 'twentytwentyfive' ),
			)
		);
	}
endif;
add_action( 'init', 'twentytwentyfive_pattern_categories' );

// Registers block binding sources.
if ( ! function_exists( 'twentytwentyfive_register_block_bindings' ) ) :
	/**
	 * Registers the post format block binding source.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return void
	 */
	function twentytwentyfive_register_block_bindings() {
		register_block_bindings_source(
			'twentytwentyfive/format',
			array(
				'label'              => _x( 'Post format name', 'Label for the block binding placeholder in the editor', 'twentytwentyfive' ),
				'get_value_callback' => 'twentytwentyfive_format_binding',
			)
		);
	}
endif;
add_action( 'init', 'twentytwentyfive_register_block_bindings' );

// Registers block binding callback function for the post format name.
if ( ! function_exists( 'twentytwentyfive_format_binding' ) ) :
	/**
	 * Callback function for the post format name block binding source.
	 *
	 * @since Twenty Twenty-Five 1.0
	 *
	 * @return string|void Post format name, or nothing if the format is 'standard'.
	 */
	function twentytwentyfive_format_binding() {
		$post_format_slug = get_post_format();

		if ( $post_format_slug && 'standard' !== $post_format_slug ) {
			return get_post_format_string( $post_format_slug );
		}
	}
endif;
/**
* Shortcode: [mostrar_proyecto]
* Descripción: Recupera integrantes de una tabla personalizada y los lista
dinámicamente.
*/
function listar_datos_proyecto_final() {
 global $wpdb; // Acceso al objeto de conexión de WordPress
 // 1. Definimos el nombre de la tabla de forma dinámica
 $nombre_tabla = $wpdb->prefix . "usuarios_proyecto";
 // 2. Realizamos la consulta (Query) de forma segura
 $resultados = $wpdb->get_results("SELECT * FROM $nombre_tabla");
 // 3. Control de errores y validación de datos (Lógica Senior)
 if (empty($resultados)) {
 return "<div style='padding:10px; border:1px solid #ff0000; color:#ff0000;'>
 ⚠️ Error: No se encontraron registros en la tabla
<code>$nombre_tabla</code>.
 Verificá que la tabla exista en phpMyAdmin.
 </div>";
 }
 // 4. Maquetación del Front-end (HTML Dinámico)
 $html = "<div class='integrantes-container' style='background:#f4f4f4; padding:20px;
border-radius:8px;'>";
 $html .= "<h3 style='margin-top:0;'>🚀 Equipo del Proyecto Integrador</h3>";
 $html .= "<ul style='list-style:none; padding:0;'>";

 foreach ($resultados as $fila) {
 // esc_html sanitiza la salida: seguridad obligatoria
 $html .= "<li style='margin-bottom:10px; border-bottom:1px solid #ddd;
padding-bottom:5px;'>";
 $html .= "<strong>ID #{$fila->id}:</strong> " . esc_html($fila->nombre) . " <span
style='color:#666;'>(" . esc_html($fila->rol) . ")</span>";
 $html .= "</li>";
 }

 $html .= "</ul>";
 $html .= "</div>";
 return $html; // Los shortcodes SIEMPRE deben retornar el contenido
}
// 5. Registrar el disparador para el editor
add_shortcode('mostrar_proyecto', 'listar_datos_proyecto_final');

/**
 * Shortcode: [rac_panel]
 * Panel de control del sistema RAC — Residue Alignment Control
 */
function rac_panel_control() {
    global $wpdb;
    $tabla = $wpdb->prefix . 'rac_clasificaciones';
    $datos = $wpdb->get_results("SELECT * FROM $tabla ORDER BY cantidad DESC");

    if ( empty($datos) ) {
        return "<div style='padding:16px;border:1px solid #e11d48;color:#e11d48;border-radius:8px;'>
            ⚠️ No se encontraron datos en <code>$tabla</code>. Verificá phpMyAdmin.
        </div>";
    }

    $colores = [
        'Electrónico'  => '#6366f1',
        'Desechable'   => '#f59e0b',
        'Reciclable'   => '#3ab54a',
        'Orgánico'     => '#a16207',
        'Metal'        => '#64748b',
        'Contingencia' => '#e11d48',
    ];

    $iconos = [
        'Electrónico'  => '🔌',
        'Desechable'   => '🧴',
        'Reciclable'   => '♻️',
        'Orgánico'     => '🌿',
        'Metal'        => '⚙️',
        'Contingencia' => '⚠️',
    ];

    $total = array_sum(array_column($datos, 'cantidad'));

    $html  = "<div style='font-family:DM Sans,sans-serif;background:#f7f7f7;border-radius:14px;padding:28px;border:1px solid rgba(58,181,74,0.25);'>";

    // Header
    $html .= "<div style='display:flex;align-items:center;gap:12px;margin-bottom:24px;'>";
    $html .= "<div style='background:#111;border-radius:10px;padding:10px 16px;'>";
    $html .= "<span style='color:#3ab54a;font-size:18px;font-weight:700;letter-spacing:1px;'>RAC</span>";
    $html .= "</div>";
    $html .= "<div>";
    $html .= "<h3 style='margin:0;color:#111;font-size:18px;'>Panel de Control</h3>";
    $html .= "<p style='margin:0;color:#555;font-size:13px;'>Residue Alignment Control · Estado en tiempo real</p>";
    $html .= "</div></div>";

    // Stat total
    $html .= "<div style='background:#fff;border-radius:10px;padding:16px 20px;margin-bottom:20px;border:1px solid rgba(58,181,74,0.25);display:flex;justify-content:space-between;align-items:center;'>";
    $html .= "<span style='color:#555;font-size:14px;'>Total de residuos clasificados</span>";
    $html .= "<span style='color:#3ab54a;font-size:26px;font-weight:700;'>$total</span>";
    $html .= "</div>";

    // Tarjetas por categoría
    $html .= "<div style='display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:14px;margin-bottom:20px;'>";

    foreach ( $datos as $fila ) {
        $cat    = esc_html($fila->categoria);
        $color  = isset($colores[$cat]) ? $colores[$cat] : '#888';
        $icono  = isset($iconos[$cat])  ? $iconos[$cat]  : '📦';
        $pct    = $total > 0 ? round(($fila->cantidad / $total) * 100) : 0;
        $ultimo = esc_html($fila->ultimo_objeto);
        $conf   = intval($fila->confianza_pct);

        $html .= "<div style='background:#fff;border-radius:10px;padding:16px;border-left:4px solid $color;border:1px solid rgba(0,0,0,0.07);border-left:4px solid $color;'>";
        $html .= "<div style='display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;'>";
        $html .= "<span style='font-size:20px;'>$icono</span>";
        $html .= "<span style='background:$color;color:#fff;font-size:11px;padding:3px 8px;border-radius:20px;font-weight:600;'>$pct%</span>";
        $html .= "</div>";
        $html .= "<div style='font-weight:700;color:#111;font-size:15px;margin-bottom:4px;'>$cat</div>";
        $html .= "<div style='font-size:24px;font-weight:700;color:$color;margin-bottom:8px;'>{$fila->cantidad}</div>";
        $html .= "<div style='font-size:11px;color:#555;margin-bottom:4px;'>Último: $ultimo</div>";

        // Barra de confianza
        $conf_color = $conf >= 80 ? '#3ab54a' : ($conf >= 60 ? '#f59e0b' : '#e11d48');
        $html .= "<div style='font-size:11px;color:#555;margin-bottom:4px;'>Confianza IA: <strong style='color:$conf_color;'>$conf%</strong></div>";
        $html .= "<div style='background:#eee;border-radius:4px;height:4px;'>";
        $html .= "<div style='background:$conf_color;width:{$conf}%;height:4px;border-radius:4px;'></div>";
        $html .= "</div>";

        $html .= "</div>"; // tarjeta
    }

    $html .= "</div>"; // grid

    // Footer
    $ts = current_time('d/m/Y H:i');
    $html .= "<div style='text-align:right;font-size:11px;color:#555;'>Última actualización: $ts</div>";
    $html .= "</div>"; // contenedor

    return $html;
}
add_shortcode('rac_panel', 'rac_panel_control');