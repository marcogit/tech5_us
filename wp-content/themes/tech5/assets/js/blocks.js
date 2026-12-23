( function ( blocks, element, blockEditor, components ) {
	var el = element.createElement;
	var Fragment = element.Fragment;
	var useBlockProps = blockEditor.useBlockProps;
	var InnerBlocks = blockEditor.InnerBlocks;
	var InspectorControls = blockEditor.InspectorControls;
	var RichText = blockEditor.RichText;
	var PanelBody = components.PanelBody;
	var SelectControl = components.SelectControl;
	var ToggleControl = components.ToggleControl;
	var Button = components.Button;
	var MediaUpload = blockEditor.MediaUpload;
	var MediaUploadCheck = blockEditor.MediaUploadCheck;

	var themeUri = ( window.tech5BlockData && window.tech5BlockData.themeUri ) ? window.tech5BlockData.themeUri : '';

	var GLASS_CARD_TEMPLATE = [
		[
			'core/image',
			{
				url: themeUri + '/assets/icons/domain/glass-card-placeholder.svg',
				alt: '',
				width: '62px',
				height: '65px',
				scale: 'contain',
				sizeSlug: 'full',
				className: 'tech5-glass-card-icon'
			}
		],
		[
			'core/heading',
			{
				level: 4,
				content: 'Digital Lineup:',
				className: 'tech5-glass-card-title',
				fontFamily: 'display',
				textColor: 'secondary',
				style: {
					typography: {
						fontSize: '16px',
						fontWeight: '700',
						lineHeight: 'normal'
					}
				}
			}
		],
		[
			'core/paragraph',
			{
				content: 'Witnesses can identify or corroborate a person of interest based on facial appearance.',
				className: 'tech5-glass-card-text',
				fontFamily: 'utility',
				textColor: 'text-secondary',
				style: {
					typography: {
						fontSize: '14px',
						fontWeight: '400',
						lineHeight: '1.5'
					}
				}
			}
		]
	];

	blocks.registerBlockType( 'tech5/glass-card', {
		apiVersion: 3,
		title: 'Glass Card',
		description: 'Figma Glass Card (Icon + Title + Text). 100% editable.',
		category: 'tech5',
		icon: 'id',
		keywords: [ 'tech5', 'glass', 'card', 'icon' ],
		supports: {
			html: false,
			align: false
		},
		example: {},
		edit: function () {
			var blockProps = useBlockProps( {
				className: 'wp-block-group tech5-glass-card is-style-tech5-glass-card'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks, {
					template: GLASS_CARD_TEMPLATE,
					templateLock: false
				} )
			);
		},
		save: function () {
			var blockProps = useBlockProps.save( {
				className: 'wp-block-group tech5-glass-card is-style-tech5-glass-card'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks.Content )
			);
		}
	} );

	var ICON_TEXT_TEMPLATE = [
		[
			'core/image',
			{
				url: themeUri + '/assets/icons/domain/glass-card-placeholder.svg',
				alt: '',
				width: '24px',
				height: '24px',
				scale: 'contain',
				sizeSlug: 'full',
				className: 'tech5-icon-item-icon'
			}
		],
		[
			'core/paragraph',
			{
				content: 'Electronic fingerprint capture',
				className: 'tech5-icon-item-text',
				fontFamily: 'display',
				textColor: 'text-secondary',
				style: {
					typography: {
						fontSize: '16px',
						fontWeight: '400',
						lineHeight: 'normal'
					}
				}
			}
		]
	];

	blocks.registerBlockType( 'tech5/icon-text-item', {
		apiVersion: 3,
		title: 'Icon + Text Item',
		description: 'List item with 48x48 (#1b3a6a) icon box and Montserrat 16px text. 100% editable.',
		category: 'tech5',
		icon: 'list-view',
		keywords: [ 'tech5', 'icon', 'list', 'item', 'text' ],
		supports: {
			html: false,
			align: false
		},
		example: {},
		edit: function () {
			var blockProps = useBlockProps( {
				className: 'tech5-icon-item'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks, {
					template: ICON_TEXT_TEMPLATE,
					templateLock: false
				} )
			);
		},
		save: function () {
			var blockProps = useBlockProps.save( {
				className: 'tech5-icon-item'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks.Content )
			);
		}
	} );

	var CREDENTIAL_CARD_TEMPLATE = [
		[
			'core/image',
			{
				url: themeUri + '/assets/icons/domain/glass-card-placeholder.svg',
				alt: '',
				width: '49px',
				height: '48px',
				scale: 'contain',
				sizeSlug: 'full',
				className: 'tech5-credential-icon'
			}
		],
		[
			'core/group',
			{
				className: 'tech5-credential-copy',
				style: {
					spacing: {
						blockGap: '8px'
					}
				},
				layout: {
					type: 'flex',
					orientation: 'vertical',
					justifyContent: 'left'
				}
			},
			[
				[
					'core/heading',
					{
						level: 4,
						content: 'BIOMETRIC CAPTURE',
						className: 'tech5-credential-title',
						fontFamily: 'display',
						textColor: 'primary-dark',
						style: {
							typography: {
								fontSize: '12px',
								fontWeight: '800',
								lineHeight: '1.5',
								letterSpacing: '0.6px',
								textTransform: 'uppercase'
							}
						}
					}
				],
				[
					'core/paragraph',
					{
						content: 'Anytime, anywhere',
						className: 'tech5-credential-subtitle',
						fontFamily: 'display',
						textColor: 'text-secondary',
						style: {
							typography: {
								fontSize: '12px',
								fontWeight: '400',
								lineHeight: '1.5',
								letterSpacing: '0.6px'
							}
						}
					}
				]
			]
		]
	];

	blocks.registerBlockType( 'tech5/credential-card', {
		apiVersion: 3,
		title: 'Credential Card',
		description: 'Responsive credential card (top icon on mobile, left icon on tablet/desktop) with 12px ExtraBold title and 12px Regular subtitle.',
		category: 'tech5',
		icon: 'awards',
		keywords: [ 'tech5', 'credential', 'card', 'biometric', 'responsive' ],
		supports: {
			html: false,
			align: false
		},
		example: {},
		edit: function () {
			var blockProps = useBlockProps( {
				className: 'tech5-credential-card'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks, {
					template: CREDENTIAL_CARD_TEMPLATE,
					templateLock: false
				} )
			);
		},
		save: function () {
			var blockProps = useBlockProps.save( {
				className: 'tech5-credential-card'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks.Content )
			);
		}
	} );

	var NUMBERED_TEXT_TEMPLATE = [
		[
			'core/paragraph',
			{
				content: '1',
				className: 'tech5-numbered-box',
				fontFamily: 'display',
				style: {
					typography: {
						fontSize: '18px',
						fontWeight: '700',
						lineHeight: 'normal'
					}
				}
			}
		],
		[
			'core/group',
			{
				className: 'tech5-numbered-copy',
				style: {
					spacing: {
						blockGap: '0px'
					}
				},
				layout: {
					type: 'flex',
					orientation: 'vertical',
					justifyContent: 'left'
				}
			},
			[
				[
					'core/heading',
					{
						level: 4,
						content: 'Consent-Based Data',
						className: 'tech5-numbered-title',
						fontFamily: 'display',
						textColor: 'text-secondary',
						style: {
							typography: {
								fontSize: '16px',
								fontWeight: '700',
								lineHeight: 'normal'
							}
						}
					}
				],
				[
					'core/paragraph',
					{
						content: 'We train our algorithms on consent-based, depersonalized data.',
						className: 'tech5-numbered-text',
						fontFamily: 'display',
						textColor: 'text-secondary',
						style: {
							typography: {
								fontSize: '16px',
								fontWeight: '400',
								lineHeight: 'normal'
							}
						}
					}
				]
			]
		]
	];

	blocks.registerBlockType( 'tech5/numbered-text-item', {
		apiVersion: 3,
		title: 'Numbered + Text Item',
		description: 'Numbered list item with 48x48 (#1b3a6a) number box, 16px Bold title, and 16px Regular text.',
		category: 'tech5',
		icon: 'editor-ol',
		keywords: [ 'tech5', 'numbered', 'number', 'list', 'item' ],
		supports: {
			html: false,
			align: false
		},
		example: {},
		edit: function () {
			var blockProps = useBlockProps( {
				className: 'tech5-numbered-item'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks, {
					template: NUMBERED_TEXT_TEMPLATE,
					templateLock: false
				} )
			);
		},
		save: function () {
			var blockProps = useBlockProps.save( {
				className: 'tech5-numbered-item'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks.Content )
			);
		}
	} );

	var GLASS_CARD_LINK_TEMPLATE = [
		[
			'core/heading',
			{
				level: 4,
				content: 'Law enforcement',
				className: 'tech5-glass-link-title',
				fontFamily: 'display',
				textColor: 'secondary',
				style: {
					typography: {
						fontSize: '18px',
						fontWeight: '700',
						lineHeight: 'normal'
					}
				}
			}
		],
		[
			'core/paragraph',
			{
				content: 'Booking units, identification bureaus, crime labs, and investigative divisions use TECH5 to generate capture-ready biometric records, investigative leads, identify suspects, all in one browser-based workflow.',
				className: 'tech5-glass-link-text',
				fontFamily: 'display',
				textColor: 'text-secondary',
				style: {
					typography: {
						fontSize: '16px',
						fontWeight: '400',
						lineHeight: 'normal'
					}
				}
			}
		],
		[
			'core/paragraph',
			{
				content: '<a href="#">Explore Law Enforcement Solutions →</a>',
				className: 'tech5-glass-link-action',
				fontFamily: 'display',
				textColor: 'accent',
				style: {
					typography: {
						fontSize: '16px',
						fontWeight: '700',
						lineHeight: '1.4'
					}
				}
			}
		]
	];

	blocks.registerBlockType( 'tech5/glass-card-link', {
		apiVersion: 3,
		title: 'Glass Card + Link',
		description: 'Glass Card without icon featuring 18px Bold title, 16px Regular text, and 16px Bold accent link.',
		category: 'tech5',
		icon: 'admin-links',
		keywords: [ 'tech5', 'glass', 'card', 'link' ],
		supports: {
			html: false,
			align: false
		},
		example: {},
		edit: function () {
			var blockProps = useBlockProps( {
				className: 'wp-block-group tech5-glass-card is-style-tech5-glass-card tech5-glass-card-link'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks, {
					template: GLASS_CARD_LINK_TEMPLATE,
					templateLock: false
				} )
			);
		},
		save: function () {
			var blockProps = useBlockProps.save( {
				className: 'wp-block-group tech5-glass-card is-style-tech5-glass-card tech5-glass-card-link'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks.Content )
			);
		}
	} );

	var TIMELINE_ITEM_TEMPLATE = [
		[
			'core/image',
			{
				url: themeUri + '/assets/icons/domain/glass-card-placeholder.svg',
				alt: '',
				width: '36px',
				height: '36px',
				scale: 'contain',
				sizeSlug: 'full',
				className: 'tech5-timeline-icon'
			}
		],
		[
			'core/paragraph',
			{
				content: 'Step 1',
				className: 'tech5-timeline-pretitle',
				fontFamily: 'display',
				textColor: 'accent',
				style: {
					typography: {
						fontSize: '16px',
						fontWeight: '700',
						lineHeight: '1.5'
					}
				}
			}
		],
		[
			'core/heading',
			{
				level: 4,
				content: 'Collect Information',
				className: 'tech5-timeline-title',
				fontFamily: 'display',
				textColor: 'primary',
				style: {
					typography: {
						fontSize: '18px',
						fontWeight: '700',
						lineHeight: 'normal'
					}
				}
			}
		],
		[
			'core/paragraph',
			{
				content: 'Begin the session by entering the applicant’s biographic information and reason for processing.',
				className: 'tech5-timeline-text',
				fontFamily: 'display',
				textColor: 'text-secondary',
				style: {
					typography: {
						fontSize: '16px',
						fontWeight: '400',
						lineHeight: 'normal'
					}
				}
			}
		]
	];

	blocks.registerBlockType( 'tech5/timeline-item', {
		apiVersion: 3,
		title: 'Timeline Item',
		description: 'Individual Timeline step (70x70 Icon + optional Pretitle + Title + Text).',
		category: 'tech5',
		icon: 'marker',
		keywords: [ 'tech5', 'timeline', 'step', 'item' ],
		attributes: {
			showPretitle: {
				type: 'boolean',
				default: true
			}
		},
		supports: {
			html: false,
			align: false
		},
		example: {},
		edit: function ( props ) {
			var showPretitle = props.attributes.showPretitle;
			var blockProps = useBlockProps( {
				className: 'tech5-timeline-item' + ( showPretitle ? '' : ' is-no-pretitle' )
			} );

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Step Options', initialOpen: true },
						el( ToggleControl, {
							label: 'Show pretitle',
							checked: !! showPretitle,
							onChange: function ( val ) {
								props.setAttributes( { showPretitle: !! val } );
							}
						} )
					)
				),
				el(
					'div',
					blockProps,
					el( InnerBlocks, {
						template: TIMELINE_ITEM_TEMPLATE,
						templateLock: false
					} )
				)
			);
		},
		save: function ( props ) {
			var showPretitle = props.attributes.showPretitle;
			var blockProps = useBlockProps.save( {
				className: 'tech5-timeline-item' + ( showPretitle ? '' : ' is-no-pretitle' )
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks.Content )
			);
		}
	} );

	var TIMELINE_TEMPLATE = [
		[ 'tech5/timeline-item', { showPretitle: true } ],
		[ 'tech5/timeline-item', { showPretitle: true } ],
		[ 'tech5/timeline-item', { showPretitle: true } ]
	];

	blocks.registerBlockType( 'tech5/timeline', {
		apiVersion: 3,
		title: 'Timeline',
		description: 'Horizontal timeline with dashed connector lines, automatic row-jump, and responsive grid.',
		category: 'tech5',
		icon: 'networking',
		keywords: [ 'tech5', 'timeline', 'steps', 'workflow' ],
		attributes: {
			columns: {
				type: 'number',
				default: 3
			},
			align: {
				type: 'string',
				default: 'wide'
			}
		},
		supports: {
			html: false,
			align: [ 'wide', 'full' ]
		},
		example: {},
		edit: function ( props ) {
			var columns = props.attributes.columns === 4 ? 4 : 3;
			var blockProps = useBlockProps( {
				className: 'tech5-timeline is-cols-' + columns
			} );

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Timeline Layout', initialOpen: true },
						el( SelectControl, {
							label: 'Desktop columns',
							value: String( columns ),
							options: [
								{ label: '3 columns (with row-jump)', value: '3' },
								{ label: '4 columns (with row-jump)', value: '4' }
							],
							onChange: function ( val ) {
								props.setAttributes( { columns: parseInt( val, 10 ) === 4 ? 4 : 3 } );
							}
						} )
					)
				),
				el(
					'div',
					blockProps,
					el( InnerBlocks, {
						allowedBlocks: [ 'tech5/timeline-item' ],
						template: TIMELINE_TEMPLATE,
						templateLock: false
					} )
				)
			);
		},
		save: function ( props ) {
			var columns = props.attributes.columns === 4 ? 4 : 3;
			var blockProps = useBlockProps.save( {
				className: 'tech5-timeline is-cols-' + columns
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks.Content )
			);
		}
	} );

	var SHOWCASE_CARD_TEMPLATE = [
		[
			'core/heading',
			{
				level: 3,
				content: 'Built for Scale',
				textAlign: 'center',
				className: 'tech5-showcase-title',
				fontFamily: 'display',
				textColor: 'text-primary',
				style: {
					typography: {
						fontSize: '40px',
						fontWeight: '700',
						lineHeight: '1.2'
					}
				}
			}
		],
		[
			'core/paragraph',
			{
				content: 'Deploy biometric systems on-premises or in the cloud with scalable architecture designed for large biometric databases and high-throughput environments.',
				align: 'center',
				className: 'tech5-showcase-text',
				fontFamily: 'display',
				textColor: 'text-secondary',
				style: {
					typography: {
						fontSize: '16px',
						fontWeight: '400',
						lineHeight: '1.5'
					}
				}
			}
		],
		[
			'core/buttons',
			{
				className: 'tech5-showcase-buttons',
				layout: {
					type: 'flex',
					justifyContent: 'center'
				}
			},
			[
				[
					'core/button',
					{
						text: 'Learn More',
						backgroundColor: 'accent',
						textColor: 'white',
						className: 'tech5-showcase-button'
					}
				]
			]
		],
		[
			'core/image',
			{
				url: themeUri + '/assets/icons/domain/glass-card-placeholder.svg',
				alt: '',
				align: 'center',
				scale: 'contain',
				sizeSlug: 'full',
				className: 'tech5-showcase-image'
			}
		]
	];

	blocks.registerBlockType( 'tech5/showcase-card', {
		apiVersion: 3,
		title: 'Showcase Card',
		description: 'Centered Showcase Card with 40px Bold title and optional toggles for Text, Button/Link, and Image.',
		category: 'tech5',
		icon: 'cover-image',
		keywords: [ 'tech5', 'showcase', 'card', 'featured', 'use cases' ],
		attributes: {
			showText: {
				type: 'boolean',
				default: true
			},
			showButton: {
				type: 'boolean',
				default: true
			},
			showImage: {
				type: 'boolean',
				default: true
			}
		},
		supports: {
			html: false,
			align: false
		},
		example: {},
		edit: function ( props ) {
			var attrs = props.attributes;
			var className = 'tech5-showcase-card' +
				( attrs.showText ? '' : ' is-no-text' ) +
				( attrs.showButton ? '' : ' is-no-button' ) +
				( attrs.showImage ? '' : ' is-no-image' );

			var blockProps = useBlockProps( { className: className } );

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Visible Elements', initialOpen: true },
						el( ToggleControl, {
							label: 'Show text',
							checked: !! attrs.showText,
							onChange: function ( val ) {
								props.setAttributes( { showText: !! val } );
							}
						} ),
						el( ToggleControl, {
							label: 'Show button / link',
							checked: !! attrs.showButton,
							onChange: function ( val ) {
								props.setAttributes( { showButton: !! val } );
							}
						} ),
						el( ToggleControl, {
							label: 'Show image',
							checked: !! attrs.showImage,
							onChange: function ( val ) {
								props.setAttributes( { showImage: !! val } );
							}
						} )
					)
				),
				el(
					'div',
					blockProps,
					el( InnerBlocks, {
						template: SHOWCASE_CARD_TEMPLATE,
						templateLock: false
					} )
				)
			);
		},
		save: function ( props ) {
			var attrs = props.attributes;
			var className = 'tech5-showcase-card' +
				( attrs.showText ? '' : ' is-no-text' ) +
				( attrs.showButton ? '' : ' is-no-button' ) +
				( attrs.showImage ? '' : ' is-no-image' );

			var blockProps = useBlockProps.save( { className: className } );

			return el(
				'div',
				blockProps,
				el( InnerBlocks.Content )
			);
		}
	} );

	var CTA_TEMPLATE = [
		[
			'core/group',
			{
				className: 'tech5-cta__copy',
				layout: {
					type: 'flex',
					orientation: 'vertical',
					justifyContent: 'left'
				}
			},
			[
				[
					'core/heading',
					{
						level: 2,
						content: 'Ready to <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">Modernize</mark> Your Criminal Justice Solutions?',
						className: 'tech5-cta-title',
						fontFamily: 'display',
						textColor: 'white',
						style: {
							typography: {
								fontSize: '36px',
								fontWeight: '800',
								lineHeight: '1.2'
							}
						}
					}
				],
				[
					'core/paragraph',
					{
						content: 'Talk to a TECH5 USA specialist about deploying a modern criminal justice platform for your agency',
						className: 'tech5-cta-text',
						fontFamily: 'display',
						textColor: 'white',
						style: {
							typography: {
								fontSize: '16px',
								fontWeight: '400',
								lineHeight: '1.5'
							}
						}
					}
				],
				[
					'core/buttons',
					{
						className: 'tech5-cta-buttons'
					},
					[
						[
							'core/button',
							{
								text: 'Contact Sales',
								backgroundColor: 'accent',
								textColor: 'white',
								className: 'tech5-cta-button'
							}
						]
					]
				]
			]
		],
		[
			'core/image',
			{
				url: themeUri + '/assets/icons/domain/glass-card-placeholder.svg',
				alt: '',
				scale: 'contain',
				sizeSlug: 'full',
				className: 'tech5-cta-image'
			}
		]
	];

	blocks.registerBlockType( 'tech5/cta', {
		apiVersion: 3,
		title: 'CTA',
		description: 'Dark gradient CTA banner with 36px ExtraBold title, text, button, and responsive image.',
		category: 'tech5',
		icon: 'megaphone',
		keywords: [ 'tech5', 'cta', 'banner', 'contact', 'call to action' ],
		attributes: {
			align: {
				type: 'string',
				default: 'wide'
			}
		},
		supports: {
			html: false,
			align: [ 'wide', 'full' ]
		},
		example: {},
		edit: function () {
			var blockProps = useBlockProps( {
				className: 'tech5-cta'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks, {
					template: CTA_TEMPLATE,
					templateLock: false
				} )
			);
		},
		save: function () {
			var blockProps = useBlockProps.save( {
				className: 'tech5-cta'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks.Content )
			);
		}
	} );

	var HERO_CREDENTIALS_TEMPLATE = [
		[ 'tech5/credential-card' ],
		[ 'tech5/credential-card' ],
		[ 'tech5/credential-card' ],
		[ 'tech5/credential-card' ]
	];

	blocks.registerBlockType( 'tech5/hero-credentials', {
		apiVersion: 3,
		title: 'Hero Credentials Bar',
		description: 'Floating white bar with 4 Credential Cards and vertical dividers overlapping the Hero Banner.',
		category: 'tech5',
		icon: 'grid-view',
		keywords: [ 'tech5', 'hero', 'credentials', 'bar', 'grid' ],
		attributes: {
			align: {
				type: 'string',
				default: 'wide'
			}
		},
		supports: {
			html: false,
			align: [ 'wide', 'full' ]
		},
		example: {},
		edit: function () {
			var blockProps = useBlockProps( {
				className: 'tech5-hero-credentials'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks, {
					allowedBlocks: [ 'tech5/credential-card' ],
					template: HERO_CREDENTIALS_TEMPLATE,
					templateLock: false
				} )
			);
		},
		save: function () {
			var blockProps = useBlockProps.save( {
				className: 'tech5-hero-credentials'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks.Content )
			);
		}
	} );

	var HEADER_BOX_TEMPLATE = [
		[ 'tech5/icon-text-item' ],
		[ 'tech5/icon-text-item' ],
		[ 'tech5/icon-text-item' ]
	];

	function renderHeaderBoxIcon( iconName ) {
		if ( iconName === 'alert' ) {
			return el(
				'svg',
				{
					width: 24,
					height: 24,
					viewBox: '0 0 24 24',
					fill: 'none',
					xmlns: 'http://www.w3.org/2000/svg',
					'aria-hidden': 'true'
				},
				el( 'path', {
					d: 'M12 8V12M12 16H12.01M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z',
					stroke: '#FFFFFF',
					strokeWidth: 2,
					strokeLinecap: 'round',
					strokeLinejoin: 'round'
				} )
			);
		}

		return el(
			'svg',
			{
				width: 24,
				height: 24,
				viewBox: '0 0 24 24',
				fill: 'none',
				xmlns: 'http://www.w3.org/2000/svg',
				'aria-hidden': 'true'
			},
			el( 'path', {
				d: 'M20 6L9 17L4 12',
				stroke: '#FFFFFF',
				strokeWidth: 2,
				strokeLinecap: 'round',
				strokeLinejoin: 'round'
			} )
		);
	}

	blocks.registerBlockType( 'tech5/header-box', {
		apiVersion: 3,
		title: 'Header Box',
		description: 'Container card with a colored header bar, selectable icon badge, editable title, and inner blocks.',
		category: 'tech5',
		icon: 'feedback',
		keywords: [ 'tech5', 'header', 'box', 'card', 'provides', 'list' ],
		attributes: {
			headerColor: {
				type: 'string',
				default: 'darkblue'
			},
			headerIcon: {
				type: 'string',
				default: 'check'
			},
			title: {
				type: 'string',
				source: 'html',
				selector: '.tech5-header-box-title',
				default: 'What TECH5 Provides'
			}
		},
		supports: {
			html: false,
			align: false
		},
		example: {},
		edit: function ( props ) {
			var headerColor = props.attributes.headerColor || 'darkblue';
			var headerIcon = props.attributes.headerIcon || 'check';
			var title = props.attributes.title;

			var blockProps = useBlockProps( {
				className: 'tech5-header-box is-header-' + headerColor
			} );

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Header Settings', initialOpen: true },
						el( SelectControl, {
							label: 'Header Background Color',
							value: headerColor,
							options: [
								{ label: 'Dark Blue (#1B3A6A)', value: 'darkblue' },
								{ label: 'Dark Charcoal (#3C3C3B)', value: 'charcoal' },
								{ label: 'Teal (#006767)', value: 'teal' }
							],
							onChange: function ( val ) {
								props.setAttributes( { headerColor: val || 'darkblue' } );
							}
						} ),
						el( SelectControl, {
							label: 'Header Icon',
							value: headerIcon,
							options: [
								{ label: 'Checkmark (Provides)', value: 'check' },
								{ label: 'Alert (Does Not Provide)', value: 'alert' }
							],
							onChange: function ( val ) {
								props.setAttributes( { headerIcon: val || 'check' } );
							}
						} )
					)
				),
				el(
					'div',
					blockProps,
					el(
						'div',
						{ className: 'tech5-header-box-header' },
						el(
							'span',
							{
								className: 'tech5-header-box-badge is-icon-' + headerIcon,
								'aria-hidden': 'true'
							}
						),
						el( RichText, {
							tagName: 'h3',
							className: 'tech5-header-box-title',
							value: title,
							allowedFormats: [],
							placeholder: 'Enter box title...',
							onChange: function ( val ) {
								props.setAttributes( { title: val } );
							}
						} )
					),
					el(
						'div',
						{ className: 'tech5-header-box-body' },
						el( InnerBlocks, {
							template: HEADER_BOX_TEMPLATE,
							templateLock: false
						} )
					)
				)
			);
		},
		save: function ( props ) {
			var headerColor = props.attributes.headerColor || 'darkblue';
			var headerIcon = props.attributes.headerIcon || 'check';
			var title = props.attributes.title;

			var blockProps = useBlockProps.save( {
				className: 'tech5-header-box is-header-' + headerColor
			} );

			return el(
				'div',
				blockProps,
				el(
					'div',
					{ className: 'tech5-header-box-header' },
					el(
						'span',
						{
							className: 'tech5-header-box-badge is-icon-' + headerIcon,
							'aria-hidden': 'true'
						}
					),
					el( RichText.Content, {
						tagName: 'h3',
						className: 'tech5-header-box-title',
						value: title
					} )
				),
				el(
					'div',
					{ className: 'tech5-header-box-body' },
					el( InnerBlocks.Content )
				)
			);
		}
	} );

	var CONTACT_FLASH_TEMPLATE = [
		[
			'core/paragraph',
			{
				content: 'If you are a media representative or would like to learn more about TECH5, subscribe to our news, or request information, please contact us via <a href="mailto:communications@tech5-sa.com?subject=Contact%20from%20TECH5%20USA">communications@tech5-sa.com</a>',
				className: 'tech5-contact-flash__text'
			}
		]
	];

	blocks.registerBlockType( 'tech5/contact-flash', {
		apiVersion: 3,
		title: 'Contact Flash',
		description: 'Light gray rounded notice box with editable press/contact text and accent link (Figma 738:11036).',
		category: 'tech5',
		icon: 'megaphone',
		keywords: [ 'tech5', 'contact', 'flash', 'press', 'media', 'blog' ],
		supports: {
			html: false,
			align: false
		},
		example: {},
		edit: function () {
			var blockProps = useBlockProps( {
				className: 'tech5-contact-flash'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks, {
					template: CONTACT_FLASH_TEMPLATE,
					templateLock: false
				} )
			);
		},
		save: function () {
			var blockProps = useBlockProps.save( {
				className: 'tech5-contact-flash'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks.Content )
			);
		}
	} );

	blocks.registerBlockType( 'tech5/blog-feed', {
		apiVersion: 3,
		title: 'Blog Feed',
		description: 'Dynamic blog category filter bar and horizontal news card list ([tech5_blog]).',
		category: 'tech5',
		icon: 'list-view',
		keywords: [ 'tech5', 'blog', 'posts', 'news', 'categories' ],
		attributes: {
			postsPerPage: {
				type: 'number',
				default: 12
			},
			showFilters: {
				type: 'boolean',
				default: true
			}
		},
		supports: {
			html: false,
			align: false
		},
		example: {},
		edit: function ( props ) {
			var showFilters = props.attributes.showFilters !== false;
			var blockProps = useBlockProps( {
				className: 'tech5-blog-feed-editor-preview'
			} );

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Blog Feed Settings', initialOpen: true },
						el( ToggleControl, {
							label: 'Show category filter bar',
							checked: showFilters,
							onChange: function ( val ) {
								props.setAttributes( { showFilters: !!val } );
							}
						} )
					)
				),
				el(
					'div',
					blockProps,
					el( 'strong', null, 'Tech5 Blog Feed' ),
					el(
						'p',
						{ style: { margin: '6px 0 0', fontSize: '13px', opacity: 0.8 } },
						'Renders the horizontal category filter bar and published blog posts dynamically on the frontend (equivalent to [tech5_blog]).'
					)
				)
			);
		},
		save: function () {
			return null;
		}
	} );

	var QUOTE_BOX_TEMPLATE = [
		[
			'core/paragraph',
			{
				content: 'Don\'t miss the chance to be part of this dynamic experience – mark your calendars and join us on this exciting venture into the realms of innovation. Fill out the form on the event page to arrange a meeting with our team!',
				className: 'tech5-quote-box__text'
			}
		]
	];

	blocks.registerBlockType( 'tech5/quote-box', {
		apiVersion: 3,
		title: 'Quote Box',
		description: 'Dark navy rounded quote/callout card with teal offset accent layer (Figma 738:10749).',
		category: 'tech5',
		icon: 'format-quote',
		keywords: [ 'tech5', 'quote', 'callout', 'events', 'box' ],
		supports: {
			html: false,
			align: false
		},
		example: {},
		edit: function () {
			var blockProps = useBlockProps( {
				className: 'tech5-quote-box'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks, {
					template: QUOTE_BOX_TEMPLATE,
					templateLock: false
				} )
			);
		},
		save: function () {
			var blockProps = useBlockProps.save( {
				className: 'tech5-quote-box'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks.Content )
			);
		}
	} );

	blocks.registerBlockType( 'tech5/events-feed', {
		apiVersion: 3,
		title: 'Events Feed',
		description: 'Dynamic Upcoming Events and Past Events grid ([tech5_events]).',
		category: 'tech5',
		icon: 'calendar-alt',
		keywords: [ 'tech5', 'events', 'upcoming', 'past', 'calendar' ],
		attributes: {
			showPast: {
				type: 'boolean',
				default: true
			}
		},
		supports: {
			html: false,
			align: false
		},
		example: {},
		edit: function ( props ) {
			var showPast = props.attributes.showPast !== false;
			var blockProps = useBlockProps( {
				className: 'tech5-blog-feed-editor-preview'
			} );

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Events Feed Settings', initialOpen: true },
						el( ToggleControl, {
							label: 'Show Past Events section',
							checked: showPast,
							onChange: function ( val ) {
								props.setAttributes( { showPast: !!val } );
							}
						} )
					)
				),
				el(
					'div',
					blockProps,
					el( 'strong', null, 'Tech5 Events Feed' ),
					el(
						'p',
						{ style: { margin: '6px 0 0', fontSize: '13px', opacity: 0.8 } },
						'Renders Upcoming Events and Past Events grids dynamically on the frontend (equivalent to [tech5_events]).'
					)
				)
			);
		},
		save: function () {
			return null;
		}
	} );

	var CERTIFICATION_CARD_TEMPLATE = [
		[
			'core/heading',
			{
				level: 3,
				content: '<mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-secondary-color">Independent Service</mark><br>Auditor’s Report SOC 3 at a Service Organization Relevant to Security',
				textAlign: 'center'
			}
		],
		[
			'core/paragraph',
			{
				content: 'TECH5 USA is SOC 2 compliant, with an independent SOC 3 report verifying our commitment to safeguarding your data. Download the report to see how we protect the systems that power our biometric and digital identity solutions.',
				align: 'center'
			}
		],
		[
			'core/image',
			{
				url: themeUri + '/assets/icons/domain/glass-card-placeholder.svg',
				alt: '',
				width: '240px',
				height: '220px',
				scale: 'contain',
				sizeSlug: 'full'
			}
		],
		[
			'core/buttons',
			{
				layout: {
					type: 'flex',
					justifyContent: 'center'
				}
			},
			[
				[
					'core/button',
					{
						text: 'Read the Report',
						backgroundColor: 'accent',
						textColor: 'white'
					}
				]
			]
		]
	];

	blocks.registerBlockType( 'tech5/certification-card', {
		apiVersion: 3,
		title: 'Certification Card',
		description: 'Centered certification card with Heading, Paragraph, Image, and Button (Figma 738:10557).',
		category: 'tech5',
		icon: 'awards',
		keywords: [ 'tech5', 'certification', 'award', 'soc', 'report', 'card' ],
		supports: {
			html: false,
			align: false
		},
		example: {},
		edit: function () {
			var blockProps = useBlockProps( {
				className: 'tech5-certification-card'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks, {
					template: CERTIFICATION_CARD_TEMPLATE,
					templateLock: false
				} )
			);
		},
		save: function () {
			var blockProps = useBlockProps.save( {
				className: 'tech5-certification-card'
			} );

			return el(
				'div',
				blockProps,
				el( InnerBlocks.Content )
			);
		}
	} );

	blocks.registerBlockType( 'tech5/positions-feed', {
		apiVersion: 3,
		title: 'Open Positions Feed',
		description: 'Dynamic 4-column grid of Open Positions ([tech5_positions]).',
		category: 'tech5',
		icon: 'businessman',
		keywords: [ 'tech5', 'careers', 'positions', 'jobs', 'open' ],
		supports: {
			html: false,
			align: false
		},
		example: {},
		edit: function () {
			var blockProps = useBlockProps( {
				className: 'tech5-blog-feed-editor-preview'
			} );

			return el(
				'div',
				blockProps,
				el( 'strong', null, 'Tech5 Open Positions Feed' ),
				el(
					'p',
					{ style: { margin: '6px 0 0', fontSize: '13px', opacity: 0.8 } },
					'Renders the Open Positions 4-column grid dynamically on the frontend (equivalent to [tech5_positions]).'
				)
			);
		},
		save: function () {
			return null;
		}
	} );

	var SPECIAL_01_DEFAULT_BG = '/wp-content/uploads/tech5-assets/sections/special-block-01-t5-capture-bg.png';

	blocks.registerBlockType( 'tech5/special-block-01-t5-capture', {
		apiVersion: 3,
		title: 'Special Block 01 — T5-Capture',
		description: 'Interactive T5-Capture graphic with editable stat badges overlaid on the background image.',
		category: 'tech5',
		icon: 'chart-bar',
		keywords: [ 'tech5', 'special', 'capture', 'stats', 'graphic', 'overlay' ],
		attributes: {
			bgUrl: {
				type: 'string',
				default: SPECIAL_01_DEFAULT_BG
			},
			bgId: {
				type: 'number',
				default: 510
			},
			stat1Value: {
				type: 'string',
				source: 'html',
				selector: '.tech5-special-stat.is-pos-1 .tech5-special-stat__value',
				default: '+50%'
			},
			stat1Label: {
				type: 'string',
				source: 'html',
				selector: '.tech5-special-stat.is-pos-1 .tech5-special-stat__label',
				default: 'FASTER PROCESSING'
			},
			stat2Value: {
				type: 'string',
				source: 'html',
				selector: '.tech5-special-stat.is-pos-2 .tech5-special-stat__value',
				default: '99%'
			},
			stat2Label: {
				type: 'string',
				source: 'html',
				selector: '.tech5-special-stat.is-pos-2 .tech5-special-stat__label',
				default: 'HIGHER ACCURACY'
			},
			stat3Value: {
				type: 'string',
				source: 'html',
				selector: '.tech5-special-stat.is-pos-3 .tech5-special-stat__value',
				default: '100%'
			},
			stat3Label: {
				type: 'string',
				source: 'html',
				selector: '.tech5-special-stat.is-pos-3 .tech5-special-stat__label',
				default: 'COMPLIANCE'
			}
		},
		supports: {
			html: false,
			align: false
		},
		example: {},
		edit: function ( props ) {
			var a = props.attributes;
			var bgUrl = a.bgUrl || SPECIAL_01_DEFAULT_BG;

			var blockProps = useBlockProps( {
				className: 'tech5-special-block-01'
			} );

			function renderEditableBadge( posClass, valKey, labelKey, valPlaceholder, labelPlaceholder ) {
				return el(
					'div',
					{ className: 'tech5-special-stat ' + posClass },
					el( RichText, {
						tagName: 'p',
						className: 'tech5-special-stat__value',
						value: a[ valKey ],
						allowedFormats: [],
						placeholder: valPlaceholder,
						onChange: function ( val ) {
							var patch = {};
							patch[ valKey ] = val;
							props.setAttributes( patch );
						}
					} ),
					el( RichText, {
						tagName: 'p',
						className: 'tech5-special-stat__label',
						value: a[ labelKey ],
						allowedFormats: [],
						placeholder: labelPlaceholder,
						onChange: function ( val ) {
							var patch = {};
							patch[ labelKey ] = val;
							props.setAttributes( patch );
						}
					} )
				);
			}

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Background Graphic', initialOpen: true },
						MediaUploadCheck && MediaUpload && el(
							MediaUploadCheck,
							null,
							el( MediaUpload, {
								onSelect: function ( media ) {
									if ( media && media.url ) {
										props.setAttributes( {
											bgUrl: media.url,
											bgId: media.id || 0
										} );
									}
								},
								allowedTypes: [ 'image' ],
								value: a.bgId,
								render: function ( obj ) {
									return el(
										Button,
										{
											variant: 'secondary',
											onClick: obj.open,
											style: { marginRight: '8px' }
										},
										'Change Background Image'
									);
								}
							} )
						),
						Button && el(
							Button,
							{
								variant: 'tertiary',
								isDestructive: true,
								onClick: function () {
									props.setAttributes( {
										bgUrl: SPECIAL_01_DEFAULT_BG,
										bgId: 510
									} );
								}
							},
							'Reset'
						)
					)
				),
				el(
					'div',
					blockProps,
					el( 'img', {
						src: bgUrl,
						alt: 'T5-Capture biometric enrollment metrics',
						className: 'tech5-special-block-01__bg'
					} ),
					renderEditableBadge( 'is-pos-1', 'stat1Value', 'stat1Label', '+50%', 'FASTER PROCESSING' ),
					renderEditableBadge( 'is-pos-2', 'stat2Value', 'stat2Label', '99%', 'HIGHER ACCURACY' ),
					renderEditableBadge( 'is-pos-3', 'stat3Value', 'stat3Label', '100%', 'COMPLIANCE' )
				)
			);
		},
		save: function ( props ) {
			var a = props.attributes;
			var bgUrl = a.bgUrl || SPECIAL_01_DEFAULT_BG;

			var blockProps = useBlockProps.save( {
				className: 'tech5-special-block-01'
			} );

			function renderSavedBadge( posClass, valValue, labelValue ) {
				return el(
					'div',
					{ className: 'tech5-special-stat ' + posClass },
					el( RichText.Content, {
						tagName: 'p',
						className: 'tech5-special-stat__value',
						value: valValue
					} ),
					el( RichText.Content, {
						tagName: 'p',
						className: 'tech5-special-stat__label',
						value: labelValue
					} )
				);
			}

			return el(
				'div',
				blockProps,
				el( 'img', {
					src: bgUrl,
					alt: 'T5-Capture biometric enrollment metrics',
					className: 'tech5-special-block-01__bg'
				} ),
				renderSavedBadge( 'is-pos-1', a.stat1Value, a.stat1Label ),
				renderSavedBadge( 'is-pos-2', a.stat2Value, a.stat2Label ),
				renderSavedBadge( 'is-pos-3', a.stat3Value, a.stat3Label )
			);
		}
	} );

	var SPECIAL_02_DEFAULT_BG = '/wp-content/uploads/tech5-assets/sections/special-block-02-t5-investigative-bg.png';
	var SPECIAL_02_ICONS = {
		records: '/wp-content/uploads/tech5-assets/icons/icon-sb02-folder-open.svg',
		candidates: '/wp-content/uploads/tech5-assets/icons/icon-sb02-user-group.svg',
		evidences: '/wp-content/uploads/tech5-assets/icons/icon-sb02-photograph.svg'
	};

	blocks.registerBlockType( 'tech5/special-block-02-t5-investigative', {
		apiVersion: 3,
		title: 'Special Block 02 — T5-Investigative',
		description: 'Interactive T5-Investigative graphic with editable stat cards (Related Records, Candidates, Evidences).',
		category: 'tech5',
		icon: 'chart-bar',
		keywords: [ 'tech5', 'special', 'investigative', 'investigate', 'stats', 'records' ],
		attributes: {
			bgUrl: {
				type: 'string',
				default: SPECIAL_02_DEFAULT_BG
			},
			bgId: {
				type: 'number',
				default: 517
			},
			stat1Value: {
				type: 'string',
				source: 'html',
				selector: '.tech5-special-stat-card.is-sb02-pos-1 .tech5-special-stat__value',
				default: '5'
			},
			stat1Label: {
				type: 'string',
				source: 'html',
				selector: '.tech5-special-stat-card.is-sb02-pos-1 .tech5-special-stat-card__label',
				default: 'Related Records'
			},
			stat2Value: {
				type: 'string',
				source: 'html',
				selector: '.tech5-special-stat-card.is-sb02-pos-2 .tech5-special-stat__value',
				default: '12'
			},
			stat2Label: {
				type: 'string',
				source: 'html',
				selector: '.tech5-special-stat-card.is-sb02-pos-2 .tech5-special-stat-card__label',
				default: 'Candidates'
			},
			stat3Value: {
				type: 'string',
				source: 'html',
				selector: '.tech5-special-stat-card.is-sb02-pos-3 .tech5-special-stat__value',
				default: '3'
			},
			stat3Label: {
				type: 'string',
				source: 'html',
				selector: '.tech5-special-stat-card.is-sb02-pos-3 .tech5-special-stat-card__label',
				default: 'Evidences'
			}
		},
		supports: {
			html: false,
			align: false
		},
		example: {},
		edit: function ( props ) {
			var a = props.attributes;
			var bgUrl = a.bgUrl || SPECIAL_02_DEFAULT_BG;

			var blockProps = useBlockProps( {
				className: 'tech5-special-block-02'
			} );

			function renderEditableCard( posClass, iconUrl, valKey, labelKey, valPlaceholder, labelPlaceholder ) {
				return el(
					'div',
					{ className: 'tech5-special-stat-card ' + posClass },
					el(
						'div',
						{ className: 'tech5-special-stat-card__top' },
						el( 'img', {
							src: iconUrl,
							alt: '',
							className: 'tech5-special-stat-card__icon',
							'aria-hidden': 'true'
						} ),
						el( RichText, {
							tagName: 'p',
							className: 'tech5-special-stat__value',
							value: a[ valKey ],
							allowedFormats: [],
							placeholder: valPlaceholder,
							onChange: function ( val ) {
								var patch = {};
								patch[ valKey ] = val;
								props.setAttributes( patch );
							}
						} )
					),
					el( RichText, {
						tagName: 'p',
						className: 'tech5-special-stat-card__label',
						value: a[ labelKey ],
						allowedFormats: [],
						placeholder: labelPlaceholder,
						onChange: function ( val ) {
							var patch = {};
							patch[ labelKey ] = val;
							props.setAttributes( patch );
						}
					} )
				);
			}

			return el(
				Fragment,
				null,
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Background Graphic', initialOpen: true },
						MediaUploadCheck && MediaUpload && el(
							MediaUploadCheck,
							null,
							el( MediaUpload, {
								onSelect: function ( media ) {
									if ( media && media.url ) {
										props.setAttributes( {
											bgUrl: media.url,
											bgId: media.id || 0
										} );
									}
								},
								allowedTypes: [ 'image' ],
								value: a.bgId,
								render: function ( obj ) {
									return el(
										Button,
										{
											variant: 'secondary',
											onClick: obj.open,
											style: { marginRight: '8px' }
										},
										'Change Background Image'
									);
								}
							} )
						),
						Button && el(
							Button,
							{
								variant: 'tertiary',
								isDestructive: true,
								onClick: function () {
									props.setAttributes( {
										bgUrl: SPECIAL_02_DEFAULT_BG,
										bgId: 517
									} );
								}
							},
							'Reset'
						)
					)
				),
				el(
					'div',
					blockProps,
					el( 'img', {
						src: bgUrl,
						alt: 'T5-Investigate biometric investigation workflow',
						className: 'tech5-special-block-02__bg'
					} ),
					renderEditableCard( 'is-sb02-pos-1', SPECIAL_02_ICONS.records, 'stat1Value', 'stat1Label', '5', 'Related Records' ),
					renderEditableCard( 'is-sb02-pos-2', SPECIAL_02_ICONS.candidates, 'stat2Value', 'stat2Label', '12', 'Candidates' ),
					renderEditableCard( 'is-sb02-pos-3', SPECIAL_02_ICONS.evidences, 'stat3Value', 'stat3Label', '3', 'Evidences' )
				)
			);
		},
		save: function ( props ) {
			var a = props.attributes;
			var bgUrl = a.bgUrl || SPECIAL_02_DEFAULT_BG;

			var blockProps = useBlockProps.save( {
				className: 'tech5-special-block-02'
			} );

			function renderSavedCard( posClass, iconUrl, valValue, labelValue ) {
				return el(
					'div',
					{ className: 'tech5-special-stat-card ' + posClass },
					el(
						'div',
						{ className: 'tech5-special-stat-card__top' },
						el( 'img', {
							src: iconUrl,
							alt: '',
							className: 'tech5-special-stat-card__icon',
							'aria-hidden': 'true'
						} ),
						el( RichText.Content, {
							tagName: 'p',
							className: 'tech5-special-stat__value',
							value: valValue
						} )
					),
					el( RichText.Content, {
						tagName: 'p',
						className: 'tech5-special-stat-card__label',
						value: labelValue
					} )
				);
			}

			return el(
				'div',
				blockProps,
				el( 'img', {
					src: bgUrl,
					alt: 'T5-Investigate biometric investigation workflow',
					className: 'tech5-special-block-02__bg'
				} ),
				renderSavedCard( 'is-sb02-pos-1', SPECIAL_02_ICONS.records, a.stat1Value, a.stat1Label ),
				renderSavedCard( 'is-sb02-pos-2', SPECIAL_02_ICONS.candidates, a.stat2Value, a.stat2Label ),
				renderSavedCard( 'is-sb02-pos-3', SPECIAL_02_ICONS.evidences, a.stat3Value, a.stat3Label )
			);
		}
	} );
} )( window.wp.blocks, window.wp.element, window.wp.blockEditor, window.wp.components );
