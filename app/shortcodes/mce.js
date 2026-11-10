(function() {
	tinymce.PluginManager.add('soft_mce_button', function( editor, url ) {
		editor.addButton( 'soft_mce_button', {
            icon: 'icon-qalab',
			tooltip: soft_trans.shortcode_soft,
			type: 'menubutton',
			minWidth: 210,
			menu: [
				{
					text: soft_trans.shortcode_box,
					onclick: function() {
						editor.windowManager.open( {
							title: soft_trans.shortcode_box,
							body: [
								{
									type: 'listbox',
									name: 'typeOftheBox',
									label: soft_trans.shortcode_style,
									'values': [
										{text: soft_trans.shortcode_info, value: 'info'},
										{text: soft_trans.shortcode_success, value: 'success'},
										{text: soft_trans.shortcode_warning, value: 'warning'},
										{text: soft_trans.shortcode_error, value: 'error'},
									]
								},
								{
									type: 'textbox',
									name: 'BoxContent',
									label: soft_trans.shortcode_content,
									value: '',
									multiline: true,
									minWidth: 300,
									minHeight: 100
								},
								{
									type: 'listbox',
									name: 'textAlign',
									label: soft_trans.text_alignement,
									'values': [
										{text: soft_trans.align_right, value: 'right'},
										{text: soft_trans.align_center, value: 'center'},
										{text: soft_trans.align_left, value: 'left'},
									]
								},

							],
							onsubmit: function( e ) {
								editor.insertContent( '[box type="' + e.data.typeOftheBox + '" align="' + e.data.textAlign + '"]'+ e.data.BoxContent +'[/box]');
							}
						});
					}
				},

				{
					text: soft_trans.shortcode_custom_title,
					onclick: function() {
						editor.windowManager.open( {
							title: soft_trans.shortcode_custom_title,
							body: [
								{
									type: 'listbox',
									name: 'formatOftheTitle',
									label: soft_trans.shortcode_format,
									'values': [
										{text: soft_trans.shortcode_h1, value: 'h1'},
										{text: soft_trans.shortcode_h2, value: 'h2'},
										{text: soft_trans.shortcode_h3, value: 'h3'},
										{text: soft_trans.shortcode_h4, value: 'h4'},
									]
								},
								{
									type    : 'textbox',
									classes : 'colorpicker',
									name: 'CustomColor',
									label: soft_trans.shortcode_color,
									value: '#272829'
								},
								{
									type    : 'textbox',
									classes : 'colorpicker',
									name: 'BackgroundColor',
									label: soft_trans.shortcode_background_color,
									value: '#f2f5f9'
								},
								{
									type: 'textbox',
									name: 'CustomSize',
									label: soft_trans.shortcode_font_size,
									value: '20'
								},
								{
									type: 'textbox',
									name: 'BoxContent',
									label: soft_trans.shortcode_content,
									value: '',
									multiline: true,
									minWidth: 300,
									minHeight: 100
								},
								{
									type: 'listbox',
									name: 'textAlign',
									label: soft_trans.text_alignement,
									'values': [
										{text: soft_trans.align_right, value: 'right'},
										{text: soft_trans.align_center, value: 'center'},
										{text: soft_trans.align_left, value: 'left'},
									]
								}

							],
							onsubmit: function( e ) {
								editor.insertContent( '[title format="' + e.data.formatOftheTitle + '" size="' + e.data.CustomSize + '" color="' + e.data.CustomColor + '" bg="' + e.data.BackgroundColor + '" align="' + e.data.textAlign + '"]'+ e.data.BoxContent +'[/title]');
							}
						});
						var windows = editor.windowManager.getWindows()[0];
		        	    var $el = jQuery( windows.$el[0] );
	                    /* check if wpColorPicker available */
	                	if( typeof jQuery.wp === 'object' && typeof jQuery.wp.wpColorPicker === 'function' ) {
	                		$el.find( '.mce-colorpicker' ).wpColorPicker();
	            		}
					}
				},
				{
					text: soft_trans.shortcode_button,
					onclick: function() {
						editor.windowManager.open( {
							title: soft_trans.shortcode_button,
							body: [
								{
									type: 'listbox',
									name: 'ButtonColor',
									label: soft_trans.shortcode_color,
									'values': [
										{text: soft_trans.shortcode_red, value: 'red'},
										{text: soft_trans.shortcode_orange, value: 'orange'},
										{text: soft_trans.shortcode_blue, value: 'blue'},
										{text: soft_trans.shortcode_green, value: 'green'},
										{text: soft_trans.shortcode_black, value: 'black'},
										{text: soft_trans.shortcode_gray, value: 'gray'},
										{text: soft_trans.shortcode_white, value: 'white'},
										{text: soft_trans.shortcode_pink, value: 'pink'},
										{text: soft_trans.shortcode_purple, value: 'purple '}
									]
								},
								{
									type: 'listbox',
									name: 'ButtonSize',
									label: soft_trans.shortcode_size,
									'values': [
										{text: soft_trans.shortcode_small, value: 'small'},
										{text: soft_trans.shortcode_medium, value: 'medium'},
										{text: soft_trans.shortcode_big, value: 'big'}
									]
								},
								{
									type: 'textbox',
									name: 'ButtonLink',
									label: soft_trans.shortcode_link,
									minWidth: 300,
									value: 'http://'
								},
								{
									type: 'textbox',
									name: 'ButtonText',
									label: soft_trans.shortcode_text,
									value: ''
								},
								{
									type: 'checkbox',
									name: 'ButtonTarget',
									label: soft_trans.shortcode_new_window,
									value: 'blank',
								},
								{
									type: 'checkbox',
									name: 'ButtonNoFollow',
									label: soft_trans.shortcode_nofollow,
									value: 'nofollow',
								}

							],
							onsubmit: function( e ) {
								editor.insertContent( '[button color="' + e.data.ButtonColor + '" size="' + e.data.ButtonSize + '" link="' + e.data.ButtonLink + '" nofollow="' + e.data.ButtonNoFollow + '" target="' + e.data.ButtonTarget + '"]'+ e.data.ButtonText +'[/button]');
							}
						});
					}
				},
				{
					text: soft_trans.shortcode_lists,
					menu: [
						{
							text: soft_trans.shortcode_check,
							onclick: function() {
								editor.insertContent( '[soft_list type="proslist"]' + editor.selection.getContent() + '[/soft_list]' );
							}
						},
						{
							text: soft_trans.shortcode_remove,
							onclick: function() {
								editor.insertContent( '[soft_list type="conslist"]' + editor.selection.getContent() + '[/soft_list]' );
							}
						},
						
					]
				},
				{
					text: soft_trans.shortcode_ad,
					menu: [
						{
							text: soft_trans.shortcode_ad1,
							onclick: function() {
								editor.insertContent( '[ad1]' );
							}
						},
						{
							text: soft_trans.shortcode_ad2,
							onclick: function() {
								editor.insertContent( '[ad2]' );
							}
						},
						{
							text: soft_trans.shortcode_ad3,
							onclick: function() {
								editor.insertContent( '[ad3]' );
							}
						},
					]
				},
			]
		});
	});
})();