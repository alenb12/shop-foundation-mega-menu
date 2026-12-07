<?php
// This file is generated. Do not modify it manually.
return array(
	'mega-menu' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'shop-foundation/mega-menu',
		'version' => '0.1.0',
		'title' => 'Mega Menu',
		'category' => 'design',
		'description' => 'A menu item that opens a wide panel. The panel shows a template part from the Menu area.',
		'keywords' => array(
			'menu',
			'dropdown',
			'navigation'
		),
		'parent' => array(
			'core/navigation'
		),
		'attributes' => array(
			'label' => array(
				'type' => 'string'
			),
			'url' => array(
				'type' => 'string'
			),
			'menuSlug' => array(
				'type' => 'string'
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false,
			'interactivity' => true
		),
		'textdomain' => 'shop-foundation-mega-menu',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php',
		'viewScriptModule' => 'file:./view.js'
	)
);
