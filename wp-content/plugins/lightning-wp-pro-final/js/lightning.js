/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */




$(document).ready(function () {

	$(document).ajaxComplete(function (event, xhr, settings) {
		if (xhr.status === 202) {
			var data = JSON.parse(xhr.responseText);
			$.notify(data.data.message, {position: "right bottom", className: 'success'});
		}
	});

	$('select').material_select();

	$('.lactivate-plugin').click(function (evt) {
		evt.preventDefault();
		var v = $('#activation_key').parsley();
		v.validate();
		if (!v.isValid()) {
			return;
		}
		var key = $('#activation_key').val();
		var email = $('#activation_email').val();
		var _this = this;
		$(_this).parent().find('blockquote').remove();
		$(_this).text('Activating...');
		$.post(ajaxurl, {
			action: 'lightning_activate_plugin',
			activation_key: key,
			activation_email: email
		}, function (resp) {
			if (resp.success === true) {
				$(_this).text('Activated successfully. Relading page... Please wait...');
				window.location.reload();
			}
			else {
				$('#activation_email').before('<blockquote>' + resp.data.message + '</blockquote>');
				$(_this).text('Activate');
			}
		})
	})


	$('.process-all').click(function (e) {
		e.preventDefault();
		var form = $(this).closest('form');

		var checked = form.serializeArray();
		var formData = {
			'settings': [],
			'pages': [],
			'plugins': [],
			'cpc': {
				category_names: '',
				blank_page_names: ''
			},
			'content': {
				keywords: '',
				post_type: '',
				yt_video: ''
			},
			'urls': {
				theme_urls: '',
				plugin_urls: ''
			}
		};
		$.each(checked, function (index, ele) {
			var name = ele.name;
			if (name.indexOf('-') !== -1) {
				var s = name.split('-');
				formData[s.shift()][s.pop()] = ele.value;
			} else {
				formData[name].push(ele.value);
			}
		});
		console.log(formData);
		startProcess.call(this, formData);
	});

	function startProcess(formData) {
		var _this = this;

		saveSettings.call(this, formData['settings']).done(function () {
			choosePages.call(_this, formData['pages']).done(function () {
				createCategories.call(_this, formData['cpc']['category_names']).done(function () {
					createBlankPages.call(_this, formData['cpc']['blank_page_names']).done(function () {
						createContent.call(_this, formData['content']).done(function () {
							var pDef = new $.Deferred();
							installPlugins.call(_this, formData['plugins'], 0, pDef);
							pDef.done(function () {
								var tuDef = new $.Deferred();
								installPluginsFromURL.call(_this, formData['urls']['plugin_urls'], tuDef);
								tuDef.done(function () {
									var finalDef = new $.Deferred();
									installThemesFromURL.call(_this, formData['urls']['theme_urls'], finalDef);
									finalDef.done(function () {
										$(_this).removeAttr('disabled').text('Process All');
										$('[type="reset"]').click();
									});
								})
							});
						});
					});
				});
			});
		});

	}

	$('.select-all').click(function (event) {  //on click
		if (this.checked) { // check select status
			$(this).closest('section').find('[type="checkbox"]').each(function () { //loop through each checkbox
				this.checked = true;  //select all checkboxes with class "checkbox1"              
			});
		} else {
			$(this).closest('section').find('[type="checkbox"]').each(function () { //loop through each checkbox
				this.checked = false; //deselect all checkboxes with class "checkbox1"                      
			});
		}
	});

	function saveSettings(settings) {
		if (settings.length === 0) {
			var def = $.Deferred();
			def.resolve();
			return def.promise();
		}
		$(this).attr('disabled', 'disabled').text('Saving settings... Please wait...');
		return $.post(ajaxurl, {
			action: 'lightning_save_settings',
			settings: settings
		});
	}

	function choosePages(pages) {
		if (pages.length === 0) {
			var def = $.Deferred();
			def.resolve();
			return def.promise();
		}
		$(this).attr('disabled', 'true').text('Creating pages....');
		return $.post(ajaxurl, {
			action: 'lightning_create_choosed_pages',
			page_names: pages
		});
	}

	function createBlankPages(pages) {
		var pages = pages.split(',');
		if (pages[0] === "") {
			var def = $.Deferred();
			def.resolve();
			return def.promise();
		}
		var _this = this;
		$(this).attr('disabled', 'true').text('Creating blank pages....');
		return $.post(ajaxurl,
				{
					action: 'lightning_create_blank_pages',
					page_names: pages
				});
	}

	function createCategories(categories) {
		var categories = categories.split(',');
		if (categories[0] === "") {
			var def = $.Deferred();
			def.resolve();
			return def.promise();
		}
		var _this = this;
		$(this).attr('disabled', 'true').text('Creating categories....');
		return $.post(ajaxurl,
				{
					action: 'lightning_create_categories',
					category_names: categories
				});
	}

	function installPlugins(plugins, index, def) {
		if (plugins.length === 0 || index === plugins.length) {
			def.resolve();
			return;
		}

		var plugin = plugins[index];
		var _this = this;
		var pName = $('[value="' + plugin + '"]').next().text();
		pName = pName === '' ? 'plugin' : pName;
		$(this).attr('disabled', 'true').text('Installing ' + pName + '... This might take time... Please Wait');
		$.post(ajaxurl,
				{
					action: 'lightning_install_plugins',
					plugin_urls: [plugin]
				},
		function () {

			if (index < plugins.length) {
				index++;
				installPlugins.call(_this, plugins, index, def);
			}
		});
	}

	function installThemes(themes, index, def) {
		if (themes.length === 0 || index === themes.length) {
			def.resolve();
			return;
		}
		var theme = themes[index];
		var _this = this;
		var pName = $('[value="' + theme + '"]').next().text();
		pName = pName === '' ? 'theme' : pName;
		$(this).attr('disabled', 'true').text('Installing ' + pName + '... This might take time... Please Wait');
		$.post(ajaxurl,
				{
					action: 'lightning_install_themes',
					theme_urls: [theme]
				},
		function () {
			if (index < themes.length) {
				index++;
				installThemes.call(_this, themes, index, def);
			}
		});
	}

	function installPluginsFromURL(pluginUrls, def) {

		if (pluginUrls === "") {
			def.resolve();
			return;
		}
		var pluginUrls = pluginUrls.split(',');
		var plugins = [];

		$.each(pluginUrls, function (index, url) {
			var _name = url.split('/').pop();
			plugins.push(url);
		});
		installPlugins.call(this, plugins, 0, def);
	}

	function installThemesFromURL(themeUrls, def) {

		if (themeUrls === "") {
			def.resolve();
			return;
		}

		var themeUrls = themeUrls.split(',');
		var themes = [];
		$.each(themeUrls, function (index, url) {
			var _name = url.split('/').pop();
			themes.push(url)
		});
		installThemes.call(this, themes, 0, def);
	}
	;

	function createContent(content) {
		if (content.keywords === '') {
			var def = $.Deferred();
			def.resolve();
			return def.promise();
		}
		var _this = this;
		$(this).attr('disabled', 'true').text('Creating content....');
		return $.post(ajaxurl,
				{
					action: 'lightning_create_content',
					content: content
				});
	}
});