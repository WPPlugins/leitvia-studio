<?php
defined( 'ABSPATH' ) || exit;
// This file is generated. Do not modify it manually.
return array(
	'a11y-bar' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/a11y-bar',
		'version' => '0.1.0',
		'title' => 'Accessibility bar',
		'category' => 'leitvia',
		'icon' => 'universal-access',
		'description' => 'Links to the easy language version, the accessibility statement and sign language for the header. With JavaScript it adds text size, high contrast and read aloud with a voice on the device.',
		'keywords' => array(
			'accessibility',
			'easy language',
			'BITV',
			'contrast',
			'text size'
		),
		'textdomain' => 'leitvia-studio',
		'attributes' => array(
			'label' => array(
				'type' => 'string',
				'source' => 'attribute',
				'selector' => 'nav',
				'attribute' => 'aria-label'
			),
			'statementUrl' => array(
				'type' => 'string',
				'source' => 'attribute',
				'selector' => '.wp-block-leitvia-a11y-bar__statement',
				'attribute' => 'href'
			),
			'statementText' => array(
				'type' => 'string',
				'source' => 'html',
				'selector' => '.wp-block-leitvia-a11y-bar__statement'
			),
			'signLanguageUrl' => array(
				'type' => 'string',
				'source' => 'attribute',
				'selector' => '.wp-block-leitvia-a11y-bar__sign-language',
				'attribute' => 'href'
			),
			'signLanguageText' => array(
				'type' => 'string',
				'source' => 'html',
				'selector' => '.wp-block-leitvia-a11y-bar__sign-language'
			)
		),
		'supports' => array(
			'anchor' => true,
			'align' => array(
				'full',
				'wide'
			),
			'html' => false,
			'multiple' => false,
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true
			),
			'typography' => array(
				'fontSize' => true
			),
			'spacing' => array(
				'padding' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'label' => 'Accessibility',
				'statementUrl' => '#',
				'statementText' => 'Accessibility statement',
				'signLanguageUrl' => '#',
				'signLanguageText' => 'Sign language'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js'
	),
	'announcement-bar' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/announcement-bar',
		'version' => '0.2.0',
		'title' => 'Announcement bar',
		'category' => 'leitvia',
		'icon' => 'megaphone',
		'description' => 'A one-line announcement with an optional link, as a full-width band at the top of the header. Visitors can dismiss it; it returns when its text changes.',
		'keywords' => array(
			'notice',
			'banner',
			'news'
		),
		'textdomain' => 'leitvia-studio',
		'attributes' => array(
			'text' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.wp-block-leitvia-announcement-bar__text'
			),
			'label' => array(
				'type' => 'string',
				'source' => 'attribute',
				'selector' => 'section',
				'attribute' => 'aria-label'
			),
			'align' => array(
				'type' => 'string',
				'default' => 'full'
			)
		),
		'supports' => array(
			'anchor' => true,
			'align' => array(
				'full',
				'wide'
			),
			'html' => false,
			'multiple' => false,
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true
			),
			'spacing' => array(
				'padding' => true
			),
			'typography' => array(
				'fontSize' => true
			)
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Quiet',
				'isDefault' => true
			),
			array(
				'name' => 'inverse',
				'label' => 'Inverse'
			)
		),
		'example' => array(
			'attributes' => array(
				'text' => 'Open day on 14 November.',
				'label' => 'Announcement'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js'
	),
	'bento' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/bento',
		'version' => '0.1.0',
		'title' => 'Bento grid',
		'category' => 'leitvia',
		'icon' => 'grid-view',
		'description' => 'Tiles in fixed sizes on a grid. The order of the tiles is the reading order on every screen.',
		'keywords' => array(
			'grid',
			'tiles',
			'cards'
		),
		'textdomain' => 'leitvia-studio',
		'allowedBlocks' => array(
			'leitvia/bento-item'
		),
		'supports' => array(
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'html' => false,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true
			)
		),
		'example' => array(
			'innerBlocks' => array(
				array(
					'name' => 'leitvia/bento-item',
					'attributes' => array(
						'size' => '2x1'
					),
					'innerBlocks' => array(
						array(
							'name' => 'core/heading',
							'attributes' => array(
								'content' => 'Fast setup',
								'level' => 3
							)
						)
					)
				),
				array(
					'name' => 'leitvia/bento-item',
					'innerBlocks' => array(
						array(
							'name' => 'core/heading',
							'attributes' => array(
								'content' => 'Accessible',
								'level' => 3
							)
						)
					)
				),
				array(
					'name' => 'leitvia/bento-item',
					'innerBlocks' => array(
						array(
							'name' => 'core/heading',
							'attributes' => array(
								'content' => 'Private',
								'level' => 3
							)
						)
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'bento-item' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/bento-item',
		'version' => '0.1.0',
		'title' => 'Bento tile',
		'category' => 'leitvia',
		'icon' => 'screenoptions',
		'description' => 'One tile of a bento grid in a fixed size.',
		'keywords' => array(
			'tile',
			'grid',
			'card'
		),
		'textdomain' => 'leitvia-studio',
		'parent' => array(
			'leitvia/bento'
		),
		'attributes' => array(
			'size' => array(
				'type' => 'string',
				'enum' => array(
					'1x1',
					'2x1',
					'1x2',
					'2x2'
				),
				'default' => '1x1'
			),
			'mobilePriority' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'supports' => array(
			'anchor' => true,
			'html' => false,
			'reusable' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'spacing' => array(
				'padding' => true
			),
			'__experimentalBorder' => array(
				'radius' => true,
				'width' => true,
				'color' => true,
				'style' => true
			),
			'shadow' => true
		),
		'example' => array(
			'attributes' => array(
				'size' => '2x1'
			),
			'innerBlocks' => array(
				array(
					'name' => 'core/heading',
					'attributes' => array(
						'content' => 'Fast setup',
						'level' => 3
					)
				),
				array(
					'name' => 'core/paragraph',
					'attributes' => array(
						'content' => 'Ready in one afternoon.'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'comparison-table' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/comparison-table',
		'version' => '0.1.0',
		'title' => 'Comparison table',
		'category' => 'leitvia',
		'icon' => 'editor-table',
		'description' => 'A table with caption, row and column headers, an optional computed column and its source. Shown as cards on small screens.',
		'keywords' => array(
			'table',
			'compare',
			'matrix'
		),
		'textdomain' => 'leitvia-studio',
		'attributes' => array(
			'caption' => array(
				'type' => 'string',
				'default' => ''
			),
			'columns' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'string'
				),
				'default' => array(
					'',
					'',
					''
				)
			),
			'rows' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'array',
					'items' => array(
						'type' => 'string'
					)
				),
				'default' => array(
					array(
						'',
						'',
						''
					),
					array(
						'',
						'',
						''
					)
				)
			),
			'highlightRow' => array(
				'type' => 'number',
				'default' => -1
			),
			'computed' => array(
				'type' => 'object',
				'default' => array(
					
				)
			),
			'source' => array(
				'type' => 'string',
				'default' => ''
			),
			'sourceDate' => array(
				'type' => 'string',
				'default' => ''
			),
			'labels' => array(
				'type' => 'object'
			)
		),
		'supports' => array(
			'anchor' => true,
			'align' => array(
				'wide'
			),
			'html' => false
		),
		'example' => array(
			'attributes' => array(
				'caption' => 'Plans compared',
				'columns' => array(
					'Feature',
					'Basic',
					'Pro'
				),
				'rows' => array(
					array(
						'Users',
						'1',
						'10'
					),
					array(
						'Support',
						'Email',
						'Phone'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'consent-embed' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/consent-embed',
		'version' => '0.1.0',
		'title' => 'Embed behind consent',
		'category' => 'leitvia',
		'icon' => 'shield',
		'description' => 'Content of another provider in an iframe, such as a configurator or a booking tool, or a video or audio file of another host, that loads only after the visitor agrees.',
		'keywords' => array(
			'iframe',
			'embed',
			'consent',
			'privacy',
			'gdpr'
		),
		'textdomain' => 'leitvia-studio',
		'attributes' => array(
			'url' => array(
				'type' => 'string',
				'default' => ''
			),
			'title' => array(
				'type' => 'string',
				'default' => ''
			),
			'aspectRatio' => array(
				'type' => 'string',
				'enum' => array(
					'16/9',
					'4/3',
					'1/1',
					'9/16',
					'fixed'
				),
				'default' => '16/9'
			),
			'height' => array(
				'type' => 'integer',
				'default' => 600
			),
			'previewId' => array(
				'type' => 'integer',
				'default' => 0
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'interactivity' => true,
			'spacing' => array(
				'margin' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'url' => 'https://planner.example.com/embed',
				'title' => 'Kitchen planner'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => '@leitvia/consent'
	),
	'consent-settings' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/consent-settings',
		'version' => '0.1.0',
		'title' => 'Consent settings',
		'category' => 'leitvia',
		'icon' => 'privacy',
		'description' => 'Lists the providers a visitor always allows, such as YouTube, and lets them revoke each one. Place it on the privacy policy page.',
		'keywords' => array(
			'privacy',
			'cookies',
			'embed',
			'gdpr'
		),
		'textdomain' => 'leitvia-studio',
		'attributes' => array(
			'text' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.wp-block-leitvia-consent-settings__text'
			)
		),
		'supports' => array(
			'anchor' => true,
			'html' => false,
			'interactivity' => true,
			'multiple' => false,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'text' => 'Providers you always allow:'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => '@leitvia/consent'
	),
	'contact-form' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/contact-form',
		'version' => '0.1.0',
		'title' => 'Contact form',
		'category' => 'leitvia',
		'icon' => 'email-alt',
		'description' => 'Name, email and message, sent by email from this site. Works without JavaScript and stores nothing on the site.',
		'keywords' => array(
			'contact',
			'form',
			'email',
			'message',
			'enquiry'
		),
		'textdomain' => 'leitvia-studio',
		'attributes' => array(
			'nameLabel' => array(
				'type' => 'string',
				'default' => ''
			),
			'emailLabel' => array(
				'type' => 'string',
				'default' => ''
			),
			'messageLabel' => array(
				'type' => 'string',
				'default' => ''
			),
			'requiredNote' => array(
				'type' => 'string',
				'default' => ''
			),
			'buttonText' => array(
				'type' => 'string',
				'default' => ''
			),
			'successMessage' => array(
				'type' => 'string',
				'default' => ''
			),
			'recipient' => array(
				'type' => 'string',
				'default' => ''
			),
			'subject' => array(
				'type' => 'string',
				'default' => ''
			),
			'privacyNote' => array(
				'type' => 'boolean',
				'default' => true
			),
			'privacyText' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide'
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'buttonText' => 'Send message'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'counter' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/counter',
		'version' => '0.1.0',
		'title' => 'Counter',
		'category' => 'leitvia',
		'icon' => 'chart-bar',
		'description' => 'A key figure with prefix, suffix and label that counts up once it comes into view.',
		'keywords' => array(
			'number',
			'statistic',
			'key figure'
		),
		'textdomain' => 'leitvia-studio',
		'attributes' => array(
			'prefix' => array(
				'type' => 'string',
				'source' => 'text',
				'selector' => '.wp-block-leitvia-counter__prefix',
				'default' => ''
			),
			'value' => array(
				'type' => 'string',
				'source' => 'text',
				'selector' => '.wp-block-leitvia-counter__value',
				'default' => ''
			),
			'suffix' => array(
				'type' => 'string',
				'source' => 'text',
				'selector' => '.wp-block-leitvia-counter__suffix',
				'default' => ''
			),
			'label' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.wp-block-leitvia-counter__label'
			)
		),
		'supports' => array(
			'anchor' => true,
			'html' => false,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => false
			),
			'typography' => array(
				'textAlign' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'value' => '1250',
				'suffix' => '+',
				'label' => 'Projects delivered'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js'
	),
	'faq' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/faq',
		'version' => '0.1.0',
		'title' => 'FAQ',
		'category' => 'leitvia',
		'icon' => 'editor-help',
		'description' => 'Questions with answers that open on click, as details blocks. Adds FAQ structured data for search engines.',
		'keywords' => array(
			'faq',
			'questions',
			'answers',
			'accordion',
			'details'
		),
		'textdomain' => 'leitvia-studio',
		'allowedBlocks' => array(
			'core/details'
		),
		'attributes' => array(
			'schema' => array(
				'type' => 'boolean',
				'default' => true
			),
			'exclusive' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'supports' => array(
			'anchor' => true,
			'align' => array(
				'wide'
			),
			'html' => false,
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'example' => array(
			'innerBlocks' => array(
				array(
					'name' => 'core/details',
					'attributes' => array(
						'summary' => 'How long does a project take?',
						'showContent' => true
					),
					'innerBlocks' => array(
						array(
							'name' => 'core/paragraph',
							'attributes' => array(
								'content' => 'Most projects take four to six weeks.'
							)
						)
					)
				),
				array(
					'name' => 'core/details',
					'attributes' => array(
						'summary' => 'Can we keep our content?'
					),
					'innerBlocks' => array(
						array(
							'name' => 'core/paragraph',
							'attributes' => array(
								'content' => 'Yes, posts, pages and media move over.'
							)
						)
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'feature-group' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/feature-group',
		'version' => '0.1.0',
		'title' => 'Feature group',
		'category' => 'leitvia',
		'icon' => 'list-view',
		'description' => 'A list of features with their count in the heading and an optional filter by plan that works without JavaScript.',
		'keywords' => array(
			'features',
			'plans',
			'filter'
		),
		'textdomain' => 'leitvia-studio',
		'allowedBlocks' => array(
			'leitvia/feature-item'
		),
		'attributes' => array(
			'heading' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.wp-block-leitvia-feature-group__title'
			),
			'countLabel' => array(
				'type' => 'string',
				'source' => 'text',
				'selector' => '.wp-block-leitvia-feature-group__count',
				'default' => ''
			),
			'filter' => array(
				'type' => 'boolean',
				'default' => false
			),
			'plans' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'string'
				),
				'default' => array(
					
				)
			),
			'labels' => array(
				'type' => 'object'
			)
		),
		'supports' => array(
			'anchor' => true,
			'align' => array(
				'wide'
			),
			'html' => false,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'heading' => 'Features'
			),
			'innerBlocks' => array(
				array(
					'name' => 'leitvia/feature-item',
					'attributes' => array(
						'title' => 'Unlimited pages',
						'text' => 'Add as many pages as you need.'
					)
				),
				array(
					'name' => 'leitvia/feature-item',
					'attributes' => array(
						'title' => 'Backups',
						'text' => 'Daily backups for thirty days.'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js'
	),
	'feature-item' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/feature-item',
		'version' => '0.1.0',
		'title' => 'Feature',
		'category' => 'leitvia',
		'icon' => 'yes',
		'description' => 'One feature with title, text and the plan that includes it.',
		'keywords' => array(
			'feature',
			'benefit'
		),
		'textdomain' => 'leitvia-studio',
		'parent' => array(
			'leitvia/feature-group'
		),
		'attributes' => array(
			'title' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.wp-block-leitvia-feature-item__title'
			),
			'text' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.wp-block-leitvia-feature-item__text'
			),
			'plan' => array(
				'type' => 'string',
				'source' => 'text',
				'selector' => '.wp-block-leitvia-feature-item__badge',
				'default' => ''
			),
			'planIndex' => array(
				'type' => 'number',
				'default' => 0
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false
		),
		'example' => array(
			'attributes' => array(
				'title' => 'Unlimited pages',
				'text' => 'Add as many pages as you need.'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'form-errors' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/form-errors',
		'version' => '0.1.0',
		'title' => 'Form error summary',
		'category' => 'leitvia',
		'icon' => 'warning',
		'description' => 'Wraps any form and lists its errors above it with links to the fields. Without JavaScript the browser and the form plugin validate as before.',
		'keywords' => array(
			'form',
			'validation',
			'accessibility',
			'errors'
		),
		'textdomain' => 'leitvia-studio',
		'supports' => array(
			'anchor' => true,
			'html' => false,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true
			),
			'layout' => array(
				'default' => array(
					'type' => 'constrained'
				)
			)
		),
		'example' => array(
			'innerBlocks' => array(
				array(
					'name' => 'core/paragraph',
					'attributes' => array(
						'content' => 'Place a form here.'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js'
	),
	'icon' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/icon',
		'version' => '0.1.0',
		'title' => 'Icon',
		'category' => 'leitvia',
		'icon' => 'star-filled',
		'description' => 'An icon from the bundled set or an icon set of the site, in the text color. Decorative without a label; with a label it is an image or a link.',
		'keywords' => array(
			'symbol',
			'pictogram',
			'svg'
		),
		'textdomain' => 'leitvia-studio',
		'attributes' => array(
			'icon' => array(
				'type' => 'string',
				'default' => 'star'
			),
			'label' => array(
				'type' => 'string',
				'default' => ''
			),
			'url' => array(
				'type' => 'string',
				'default' => ''
			),
			'size' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'large',
					'x-large',
					'xx-large'
				),
				'default' => ''
			)
		),
		'supports' => array(
			'anchor' => true,
			'html' => false,
			'color' => array(
				'text' => true,
				'background' => false,
				'link' => false
			),
			'typography' => array(
				'fontSize' => true,
				'textAlign' => true
			),
			'spacing' => array(
				'margin' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'icon' => 'star',
				'fontSize' => 'heading-l'
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css'
	),
	'icon-list' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/icon-list',
		'version' => '0.1.0',
		'title' => 'Icon list',
		'category' => 'leitvia',
		'icon' => 'editor-ul',
		'description' => 'A list whose items start with an icon instead of a bullet. One icon for the list, each item can choose its own.',
		'keywords' => array(
			'checklist',
			'list',
			'benefits',
			'features'
		),
		'textdomain' => 'leitvia-studio',
		'allowedBlocks' => array(
			'leitvia/icon-list-item'
		),
		'attributes' => array(
			'icon' => array(
				'type' => 'string',
				'default' => 'check'
			)
		),
		'providesContext' => array(
			'leitvia/iconListIcon' => 'icon'
		),
		'supports' => array(
			'anchor' => true,
			'html' => false,
			'color' => array(
				'text' => true,
				'background' => true,
				'link' => true
			),
			'typography' => array(
				'fontSize' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'icon' => 'check'
			),
			'innerBlocks' => array(
				array(
					'name' => 'leitvia/icon-list-item',
					'attributes' => array(
						'text' => 'Free delivery from 50 euros'
					)
				),
				array(
					'name' => 'leitvia/icon-list-item',
					'attributes' => array(
						'text' => 'Returns within 30 days'
					)
				),
				array(
					'name' => 'leitvia/icon-list-item',
					'attributes' => array(
						'icon' => 'phone',
						'text' => 'Advice by phone'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'icon-list-item' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/icon-list-item',
		'version' => '0.1.0',
		'title' => 'Icon list item',
		'category' => 'leitvia',
		'icon' => 'yes',
		'description' => 'One item of an icon list: the icon of the list or its own, followed by text.',
		'keywords' => array(
			'item',
			'list'
		),
		'textdomain' => 'leitvia-studio',
		'parent' => array(
			'leitvia/icon-list'
		),
		'attributes' => array(
			'icon' => array(
				'type' => 'string'
			),
			'text' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.wp-block-leitvia-icon-list-item__text'
			)
		),
		'usesContext' => array(
			'leitvia/iconListIcon'
		),
		'supports' => array(
			'html' => false,
			'reusable' => false,
			'splitting' => true
		),
		'example' => array(
			'attributes' => array(
				'text' => 'Free delivery from 50 euros'
			)
		)
	),
	'language-switch' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/language-switch',
		'version' => '0.1.0',
		'title' => 'Easy language switch',
		'category' => 'leitvia',
		'icon' => 'book',
		'description' => 'Links a page to its version in easy language and back. Shows nothing while the page has no published counterpart.',
		'keywords' => array(
			'easy language',
			'plain language',
			'accessibility',
			'BITV'
		),
		'textdomain' => 'leitvia-studio',
		'usesContext' => array(
			'postId'
		),
		'supports' => array(
			'html' => false,
			'color' => array(
				'text' => true,
				'link' => true
			),
			'typography' => array(
				'fontSize' => true
			),
			'spacing' => array(
				'margin' => true
			)
		),
		'example' => array(
			
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'load-more' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/load-more',
		'version' => '0.1.0',
		'title' => 'Load more',
		'category' => 'leitvia',
		'icon' => 'plus-alt',
		'description' => 'A link to the next page of the surrounding Query Loop. With JavaScript the next posts are added below the list instead.',
		'keywords' => array(
			'pagination',
			'infinite',
			'more'
		),
		'textdomain' => 'leitvia-studio',
		'ancestor' => array(
			'core/query'
		),
		'usesContext' => array(
			'queryId',
			'query'
		),
		'attributes' => array(
			'text' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false,
			'interactivity' => array(
				'clientNavigation' => true
			),
			'spacing' => array(
				'margin' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'text' => 'Load more'
			)
		),
		'editorScript' => 'file:./index.js',
		'viewScriptModule' => 'file:./view.js'
	),
	'map' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/map',
		'version' => '0.1.0',
		'title' => 'Map',
		'category' => 'leitvia',
		'icon' => 'location-alt',
		'description' => 'A list of places with links to OpenStreetMap, plus an interactive map that loads only after the visitor agrees.',
		'keywords' => array(
			'openstreetmap',
			'location',
			'address'
		),
		'textdomain' => 'leitvia-studio',
		'attributes' => array(
			'heading' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.wp-block-leitvia-map__heading'
			),
			'lat' => array(
				'type' => 'number',
				'default' => 52.52
			),
			'lng' => array(
				'type' => 'number',
				'default' => 13.405
			),
			'zoom' => array(
				'type' => 'integer',
				'default' => 13
			),
			'markers' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object',
					'properties' => array(
						'title' => array(
							'type' => 'string'
						),
						'address' => array(
							'type' => 'string'
						),
						'lat' => array(
							'type' => 'number'
						),
						'lng' => array(
							'type' => 'number'
						)
					)
				)
			),
			'linkText' => array(
				'type' => 'string',
				'default' => 'View on OpenStreetMap'
			),
			'height' => array(
				'type' => 'string',
				'enum' => array(
					'small',
					'medium',
					'large'
				),
				'default' => 'medium'
			)
		),
		'supports' => array(
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'html' => false,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'heading' => 'Our office',
				'markers' => array(
					array(
						'title' => 'Office',
						'address' => 'Alexanderplatz 1, Berlin',
						'lat' => 52.5219,
						'lng' => 13.4132
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewStyle' => 'file:./leaflet.css',
		'viewScriptModule' => 'file:./view.js'
	),
	'marquee' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/marquee',
		'version' => '0.1.0',
		'title' => 'Marquee',
		'category' => 'leitvia',
		'icon' => 'leftright',
		'description' => 'A list of logos or short statements that scrolls sideways, with a Pause button. Without JavaScript or with reduced motion it stays a still list.',
		'keywords' => array(
			'ticker',
			'logos',
			'carousel'
		),
		'textdomain' => 'leitvia-studio',
		'allowedBlocks' => array(
			'core/list',
			'core/image'
		),
		'supports' => array(
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'html' => false,
			'interactivity' => true,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'typography' => array(
				'fontSize' => true,
				'__experimentalFontFamily' => true
			)
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Plain',
				'isDefault' => true
			),
			array(
				'name' => 'lines',
				'label' => 'Between lines'
			),
			array(
				'name' => 'lines-caps',
				'label' => 'Between lines, capitals'
			)
		),
		'example' => array(
			'innerBlocks' => array(
				array(
					'name' => 'core/list',
					'innerBlocks' => array(
						array(
							'name' => 'core/list-item',
							'attributes' => array(
								'content' => 'Fast setup'
							)
						),
						array(
							'name' => 'core/list-item',
							'attributes' => array(
								'content' => 'Accessible'
							)
						),
						array(
							'name' => 'core/list-item',
							'attributes' => array(
								'content' => 'Private'
							)
						)
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js'
	),
	'mega-menu' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/mega-menu',
		'version' => '0.1.0',
		'title' => 'Mega menu',
		'category' => 'leitvia',
		'parent' => array(
			'core/navigation'
		),
		'icon' => 'layout',
		'description' => 'A menu item that links to an overview page and opens a large panel beside it. The panel is a template part in the area Mega menu. Without JavaScript the panel links stay in the page and open with the focus.',
		'keywords' => array(
			'menu',
			'navigation',
			'panel',
			'dropdown'
		),
		'textdomain' => 'leitvia-studio',
		'attributes' => array(
			'label' => array(
				'type' => 'string',
				'default' => ''
			),
			'url' => array(
				'type' => 'string',
				'default' => ''
			),
			'slug' => array(
				'type' => 'string',
				'default' => ''
			),
			'description' => array(
				'type' => 'string',
				'default' => ''
			),
			'icon' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false
		),
		'example' => array(
			'attributes' => array(
				'label' => 'Services',
				'url' => '#'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js'
	),
	'pricing' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/pricing',
		'version' => '0.1.0',
		'title' => 'Pricing',
		'category' => 'leitvia',
		'icon' => 'money-alt',
		'description' => 'Plans with monthly and yearly prices, a period switch that works without JavaScript and notes on tax and guarantee.',
		'keywords' => array(
			'plans',
			'prices',
			'tariffs'
		),
		'textdomain' => 'leitvia-studio',
		'allowedBlocks' => array(
			'leitvia/pricing-plan',
			'core/details'
		),
		'attributes' => array(
			'groupId' => array(
				'type' => 'string',
				'default' => ''
			),
			'legend' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => 'legend'
			),
			'monthlyLabel' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.wp-block-leitvia-pricing__monthly'
			),
			'yearlyLabel' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.wp-block-leitvia-pricing__yearly'
			),
			'taxNote' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.wp-block-leitvia-pricing__tax'
			),
			'guarantee' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.wp-block-leitvia-pricing__guarantee'
			)
		),
		'supports' => array(
			'anchor' => true,
			'align' => array(
				'wide'
			),
			'html' => false,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'legend' => 'Billing period',
				'monthlyLabel' => 'Monthly',
				'yearlyLabel' => 'Yearly'
			),
			'innerBlocks' => array(
				array(
					'name' => 'leitvia/pricing-plan',
					'attributes' => array(
						'name' => 'Basic',
						'monthly' => 9,
						'yearly' => 90
					)
				),
				array(
					'name' => 'leitvia/pricing-plan',
					'attributes' => array(
						'name' => 'Pro',
						'monthly' => 19,
						'yearly' => 190,
						'recommended' => true,
						'badge' => 'Recommended'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'pricing-plan' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/pricing-plan',
		'version' => '0.1.0',
		'title' => 'Pricing plan',
		'category' => 'leitvia',
		'icon' => 'tag',
		'description' => 'One plan with its monthly and yearly price, the saving of the yearly price and its features.',
		'keywords' => array(
			'plan',
			'price',
			'tier'
		),
		'textdomain' => 'leitvia-studio',
		'parent' => array(
			'leitvia/pricing'
		),
		'attributes' => array(
			'name' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.wp-block-leitvia-pricing-plan__name'
			),
			'monthly' => array(
				'type' => 'number',
				'default' => 0
			),
			'yearly' => array(
				'type' => 'number',
				'default' => 0
			),
			'currency' => array(
				'type' => 'string',
				'default' => 'EUR'
			),
			'monthlyText' => array(
				'type' => 'string',
				'source' => 'text',
				'selector' => '.wp-block-leitvia-pricing-plan__price--monthly',
				'default' => ''
			),
			'yearlyText' => array(
				'type' => 'string',
				'source' => 'text',
				'selector' => '.wp-block-leitvia-pricing-plan__price--yearly',
				'default' => ''
			),
			'recommended' => array(
				'type' => 'boolean',
				'default' => false
			),
			'badge' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.wp-block-leitvia-pricing-plan__badge'
			)
		),
		'supports' => array(
			'anchor' => true,
			'html' => false,
			'reusable' => false
		),
		'example' => array(
			'attributes' => array(
				'name' => 'Basic',
				'monthly' => 9,
				'yearly' => 90
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'product-compare' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/product-compare',
		'version' => '0.1.0',
		'title' => 'Product comparison',
		'category' => 'leitvia',
		'icon' => 'columns',
		'description' => 'Compares two to four WooCommerce products in a table with live prices, rating, chosen attributes, availability and an add to cart link. Shown as cards on small screens.',
		'keywords' => array(
			'compare',
			'products',
			'shop',
			'woocommerce'
		),
		'textdomain' => 'leitvia-studio',
		'attributes' => array(
			'caption' => array(
				'type' => 'string',
				'default' => ''
			),
			'products' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'integer'
				),
				'default' => array(
					
				)
			),
			'features' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'string'
				),
				'default' => array(
					
				)
			),
			'highlight' => array(
				'type' => 'integer',
				'default' => 0
			)
		),
		'supports' => array(
			'align' => array(
				'wide'
			),
			'html' => false
		),
		'example' => array(
			'attributes' => array(
				'caption' => 'Vases compared'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'query-filter' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/query-filter',
		'version' => '0.1.0',
		'title' => 'Query filter',
		'category' => 'leitvia',
		'icon' => 'filter',
		'description' => 'Lets visitors filter the posts of the surrounding Query Loop by terms and custom fields. The filters live in the URL and work without JavaScript.',
		'keywords' => array(
			'facets',
			'filter',
			'search'
		),
		'textdomain' => 'leitvia-studio',
		'ancestor' => array(
			'core/query'
		),
		'usesContext' => array(
			'queryId',
			'query'
		),
		'attributes' => array(
			'label' => array(
				'type' => 'string',
				'default' => ''
			),
			'applyLabel' => array(
				'type' => 'string',
				'default' => ''
			),
			'resetLabel' => array(
				'type' => 'string',
				'default' => ''
			),
			'facets' => array(
				'type' => 'array',
				'default' => array(
					array(
						'key' => 'category',
						'control' => 'checkbox'
					)
				),
				'items' => array(
					'type' => 'object',
					'properties' => array(
						'key' => array(
							'type' => 'string'
						),
						'control' => array(
							'type' => 'string',
							'enum' => array(
								'checkbox',
								'select'
							)
						)
					)
				)
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'label' => 'Filter posts'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js'
	),
	'rating' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/rating',
		'version' => '0.1.0',
		'title' => 'Rating',
		'category' => 'leitvia',
		'icon' => 'star-half',
		'description' => 'A star rating with its value as text, optionally a review with structured data for search engines.',
		'keywords' => array(
			'stars',
			'review',
			'score'
		),
		'textdomain' => 'leitvia-studio',
		'attributes' => array(
			'rating' => array(
				'type' => 'number',
				'default' => 0
			),
			'max' => array(
				'type' => 'integer',
				'default' => 5
			),
			'label' => array(
				'type' => 'string',
				'default' => ''
			),
			'reviewBody' => array(
				'type' => 'string',
				'default' => ''
			),
			'reviewAuthor' => array(
				'type' => 'string',
				'default' => ''
			),
			'itemName' => array(
				'type' => 'string',
				'default' => ''
			),
			'itemType' => array(
				'type' => 'string',
				'enum' => array(
					'',
					'Product',
					'Book',
					'Course',
					'Recipe',
					'SoftwareApplication',
					'LocalBusiness',
					'Movie',
					'Event',
					'CreativeWorkSeason'
				),
				'default' => ''
			)
		),
		'supports' => array(
			'anchor' => true,
			'html' => false,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => false
			),
			'typography' => array(
				'fontSize' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'rating' => 4.5,
				'label' => 'Customer service',
				'reviewBody' => 'Quick answers and a fix on the same day.',
				'reviewAuthor' => 'Alex Example'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'reveal' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/reveal',
		'version' => '0.1.0',
		'title' => 'Reveal',
		'category' => 'leitvia',
		'icon' => 'visibility',
		'description' => 'Fades or lifts its content in once as it scrolls into view. Without JavaScript or with reduced motion the content simply shows.',
		'keywords' => array(
			'animation',
			'scroll',
			'fade'
		),
		'textdomain' => 'leitvia-studio',
		'attributes' => array(
			'effect' => array(
				'type' => 'string',
				'enum' => array(
					'fade',
					'rise',
					'stagger'
				),
				'default' => 'rise'
			)
		),
		'supports' => array(
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'html' => false,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true
			),
			'layout' => array(
				'default' => array(
					'type' => 'constrained'
				)
			)
		),
		'example' => array(
			'innerBlocks' => array(
				array(
					'name' => 'core/paragraph',
					'attributes' => array(
						'content' => 'This text appears while it scrolls into view.'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js'
	),
	'share' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/share',
		'version' => '0.1.0',
		'title' => 'Share',
		'category' => 'leitvia',
		'icon' => 'share',
		'description' => 'Plain links to share this post on social networks, by email or by copying the link. Nothing loads from the networks before a click.',
		'keywords' => array(
			'social',
			'share buttons',
			'linkedin',
			'whatsapp',
			'copy link'
		),
		'textdomain' => 'leitvia-studio',
		'attributes' => array(
			'services' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'string',
					'enum' => array(
						'linkedin',
						'bluesky',
						'facebook',
						'whatsapp',
						'threads',
						'xing',
						'email',
						'copy'
					)
				),
				'default' => array(
					'linkedin',
					'bluesky',
					'whatsapp',
					'email',
					'copy'
				)
			),
			'display' => array(
				'type' => 'string',
				'enum' => array(
					'text',
					'icon-text',
					'icon'
				),
				'default' => 'icon-text'
			)
		),
		'usesContext' => array(
			'postId'
		),
		'supports' => array(
			'anchor' => true,
			'html' => false,
			'color' => array(
				'background' => true,
				'text' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'typography' => array(
				'fontSize' => true
			)
		),
		'example' => array(
			'attributes' => array(
				'services' => array(
					'linkedin',
					'bluesky',
					'email',
					'copy'
				),
				'display' => 'icon-text'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js'
	),
	'spotlight' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/spotlight',
		'version' => '0.1.0',
		'title' => 'Spotlight',
		'category' => 'leitvia',
		'icon' => 'location',
		'description' => 'An image with numbered points that open a short text each. On narrow screens the points follow the image as a list.',
		'keywords' => array(
			'hotspot',
			'image map',
			'callout'
		),
		'textdomain' => 'leitvia-studio',
		'allowedBlocks' => array(
			'core/image',
			'leitvia/spotlight-hotspot'
		),
		'supports' => array(
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'html' => false,
			'interactivity' => true,
			'spacing' => array(
				'margin' => true
			)
		),
		'example' => array(
			'innerBlocks' => array(
				array(
					'name' => 'leitvia/spotlight-hotspot',
					'attributes' => array(
						'x' => 30,
						'y' => 40,
						'label' => 'Charging port'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js'
	),
	'spotlight-hotspot' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/spotlight-hotspot',
		'version' => '0.1.0',
		'title' => 'Spotlight point',
		'category' => 'leitvia',
		'icon' => 'marker',
		'description' => 'A point on the spotlight image with a name and a short text. The name is what screen readers announce.',
		'keywords' => array(
			'hotspot',
			'point',
			'marker'
		),
		'textdomain' => 'leitvia-studio',
		'parent' => array(
			'leitvia/spotlight'
		),
		'attributes' => array(
			'x' => array(
				'type' => 'number',
				'default' => 50
			),
			'y' => array(
				'type' => 'number',
				'default' => 50
			),
			'label' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.wp-block-leitvia-spotlight-hotspot__label'
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false
		),
		'example' => array(
			'attributes' => array(
				'x' => 30,
				'y' => 40,
				'label' => 'Charging port'
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'table-of-contents' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/table-of-contents',
		'version' => '0.1.0',
		'title' => 'Table of Contents',
		'category' => 'leitvia',
		'icon' => 'list-view',
		'description' => 'Lists the headings of this page as links, built when the page renders. Marks the section being read; as a companion it stays at hand as a chapter button. In a post split into parts it groups the headings by part and links each to its part.',
		'keywords' => array(
			'toc',
			'headings',
			'outline',
			'jump links'
		),
		'textdomain' => 'leitvia-studio',
		'attributes' => array(
			'levels' => array(
				'type' => 'array',
				'items' => array(
					'type' => 'integer'
				),
				'default' => array(
					2,
					3
				)
			),
			'display' => array(
				'type' => 'string',
				'enum' => array(
					'inline',
					'companion'
				),
				'default' => 'inline'
			),
			'scope' => array(
				'type' => 'string',
				'enum' => array(
					'all',
					'part'
				),
				'default' => 'all'
			)
		),
		'usesContext' => array(
			'postId'
		),
		'styles' => array(
			array(
				'name' => 'default',
				'label' => 'Default',
				'isDefault' => true
			),
			array(
				'name' => 'lines',
				'label' => 'Lines'
			)
		),
		'supports' => array(
			'anchor' => true,
			'html' => false,
			'multiple' => false,
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			)
		),
		'example' => array(
			
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js'
	),
	'timeline' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/timeline',
		'version' => '0.1.0',
		'title' => 'Timeline',
		'category' => 'leitvia',
		'icon' => 'backup',
		'description' => 'Dated entries in order, such as milestones or the history of a company.',
		'keywords' => array(
			'history',
			'milestones',
			'chronology'
		),
		'textdomain' => 'leitvia-studio',
		'allowedBlocks' => array(
			'leitvia/timeline-item'
		),
		'supports' => array(
			'anchor' => true,
			'align' => array(
				'wide'
			),
			'html' => false,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => false
			)
		),
		'example' => array(
			'innerBlocks' => array(
				array(
					'name' => 'leitvia/timeline-item',
					'attributes' => array(
						'date' => '2019',
						'dateLabel' => '2019',
						'heading' => 'Founded'
					),
					'innerBlocks' => array(
						array(
							'name' => 'core/paragraph',
							'attributes' => array(
								'content' => 'Two designers start the studio.'
							)
						)
					)
				),
				array(
					'name' => 'leitvia/timeline-item',
					'attributes' => array(
						'date' => '2024',
						'dateLabel' => '2024',
						'heading' => 'Twenty people'
					),
					'innerBlocks' => array(
						array(
							'name' => 'core/paragraph',
							'attributes' => array(
								'content' => 'The team moves into its own office.'
							)
						)
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'timeline-item' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/timeline-item',
		'version' => '0.1.0',
		'title' => 'Timeline entry',
		'category' => 'leitvia',
		'icon' => 'marker',
		'description' => 'One entry of a timeline with a date or a label, a heading and text.',
		'keywords' => array(
			'milestone',
			'date',
			'event',
			'stage'
		),
		'textdomain' => 'leitvia-studio',
		'parent' => array(
			'leitvia/timeline'
		),
		'attributes' => array(
			'date' => array(
				'type' => 'string',
				'source' => 'attribute',
				'selector' => 'time',
				'attribute' => 'datetime',
				'default' => ''
			),
			'dateLabel' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.wp-block-leitvia-timeline-item__date'
			),
			'heading' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.wp-block-leitvia-timeline-item__heading'
			),
			'level' => array(
				'type' => 'number',
				'default' => 3
			)
		),
		'supports' => array(
			'anchor' => true,
			'html' => false,
			'reusable' => false
		),
		'example' => array(
			'attributes' => array(
				'date' => '2019',
				'dateLabel' => '2019',
				'heading' => 'Founded'
			),
			'innerBlocks' => array(
				array(
					'name' => 'core/paragraph',
					'attributes' => array(
						'content' => 'Two designers start the studio.'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css'
	),
	'wizard' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/wizard',
		'version' => '0.1.0',
		'title' => 'Wizard',
		'category' => 'leitvia',
		'icon' => 'editor-ol',
		'description' => 'A form in steps that sends its answers as URL parameters, for example to a page with a query filter. Without JavaScript all steps show at once.',
		'keywords' => array(
			'steps',
			'form',
			'assistant'
		),
		'textdomain' => 'leitvia-studio',
		'allowedBlocks' => array(
			'leitvia/wizard-step'
		),
		'attributes' => array(
			'action' => array(
				'type' => 'string',
				'source' => 'attribute',
				'selector' => 'form',
				'attribute' => 'action',
				'default' => ''
			),
			'submit' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => '.wp-block-leitvia-wizard__submit button',
				'default' => 'Show results'
			)
		),
		'supports' => array(
			'anchor' => true,
			'align' => array(
				'wide'
			),
			'html' => false,
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => false
			)
		),
		'example' => array(
			'attributes' => array(
				'submit' => 'Show results'
			),
			'innerBlocks' => array(
				array(
					'name' => 'leitvia/wizard-step',
					'attributes' => array(
						'legend' => 'What do you need?',
						'name' => 'need',
						'options' => array(
							array(
								'label' => 'Website',
								'value' => 'website'
							),
							array(
								'label' => 'Shop',
								'value' => 'shop'
							)
						)
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js'
	),
	'wizard-step' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'leitvia/wizard-step',
		'version' => '0.1.0',
		'title' => 'Wizard step',
		'category' => 'leitvia',
		'icon' => 'editor-ol',
		'description' => 'One step of a wizard: a group of fields with a legend, any blocks and an optional list of choices.',
		'keywords' => array(
			'step',
			'question',
			'fieldset'
		),
		'textdomain' => 'leitvia-studio',
		'parent' => array(
			'leitvia/wizard'
		),
		'attributes' => array(
			'legend' => array(
				'type' => 'rich-text',
				'source' => 'rich-text',
				'selector' => 'legend'
			),
			'name' => array(
				'type' => 'string',
				'default' => ''
			),
			'type' => array(
				'type' => 'string',
				'enum' => array(
					'radio',
					'checkbox'
				),
				'default' => 'radio'
			),
			'required' => array(
				'type' => 'boolean',
				'default' => false
			),
			'options' => array(
				'type' => 'array',
				'default' => array(
					
				),
				'items' => array(
					'type' => 'object',
					'properties' => array(
						'label' => array(
							'type' => 'string'
						),
						'value' => array(
							'type' => 'string'
						)
					)
				)
			)
		),
		'supports' => array(
			'html' => false,
			'reusable' => false
		),
		'example' => array(
			'attributes' => array(
				'legend' => 'What do you need?',
				'name' => 'need',
				'options' => array(
					array(
						'label' => 'Website',
						'value' => 'website'
					),
					array(
						'label' => 'Shop',
						'value' => 'shop'
					)
				)
			)
		),
		'editorScript' => 'file:./index.js'
	)
);
