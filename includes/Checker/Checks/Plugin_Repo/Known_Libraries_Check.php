<?php
/**
 * Class Known_Libraries_Check.
 *
 * @package plugin-check
 */

namespace WordPress\Plugin_Check\Checker\Checks\Plugin_Repo;

use Exception;
use WordPress\Plugin_Check\Checker\Check_Categories;
use WordPress\Plugin_Check\Checker\Check_Result;
use WordPress\Plugin_Check\Checker\Checks\Abstract_File_Check;
use WordPress\Plugin_Check\Traits\Amend_Check_Result;
use WordPress\Plugin_Check\Traits\Stable_Check;

/**
 * Check to detect known third-party libraries.
 *
 * @since 2.0.0
 */
class Known_Libraries_Check extends Abstract_File_Check {

	use Amend_Check_Result;
	use Stable_Check;

	/**
	 * Third-party libraries to detect, keyed by name.
	 *
	 * Each entry has a 'file_regex' for matching file names, an optional
	 * 'content_regex' for matching file contents, and an optional 'issue'
	 * field indicating the type of issue (license, pro, deprecated, updater).
	 *
	 * Core libraries (jQuery, Underscore, Backbone, etc.) are handled by
	 * File_Type_Check::look_for_library_core_files() and are not duplicated here.
	 *
	 * @since 2.0.0
	 * @var array
	 */
	const THIRD_PARTY_LIBRARIES = array(

		/******************** Third-party libraries */

		'Bootstrap Date Picker'             => array(
			'file_regex' => '/(?<!locales)\/bootstrap-datepicker(\.[\w]*)*\.(js|css)(?!\/)/i',
		),
		'Bootstrap Color Picker'            => array(
			'file_regex' => '/(?<!locales)\/bootstrap-colorpicker(\.[\w]*)*\.(js|css)(?!\/)/i',
		),
		'Bootstrap Toggle'                  => array(
			'file_regex' => '/(?<!locales)\/bootstrap-toggle(\.[\w]*)*\.(js|css)(?!\/)/i',
		),
		'Bootstrap'                         => array(
			'file_regex'    => '/\/bootstrap[0-9]?([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/Bootstrap v/i',
		),
		'FancyBox'                          => array(
			'file_regex' => '/\/(jquery\.)?fancybox([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Select2'                           => array(
			'file_regex' => '/select2([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Font Awesome Free'                 => array(
			'file_regex'    => '/(all|brands|conflict-detection|fontawesome|font-awesome|regular|solid|v4-shims)(\.min)?\.js(?!\/)/i',
			'content_regex' => '/fontawesome/i',
		),
		'Selectize.js'                      => array(
			'file_regex' => '/selectize([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'JavaScript Cookie'                 => array(
			'file_regex' => '/js[\.-]cookie([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Daypilot Lite'                     => array(
			'file_regex'    => '/daypilot-all([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/DayPilot Lite/i',
		),
		'Waypoints'                         => array(
			'file_regex' => '/(jquery[\.|-])?waypoints([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery Validate'                   => array(
			'file_regex' => '/jquery\.validate([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery Colorbox'                   => array(
			'file_regex' => '/jquery\.colorbox([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Coloris'                           => array(
			'file_regex' => '/coloris([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'evol-colorpicker'                  => array(
			'file_regex' => '/evol-colorpicker([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'cropperjs'                         => array(
			'file_regex' => '/cropper([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery fancytree'                  => array(
			'file_regex' => '/jquery\.fancytree-all-deps([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery MiniColors'                 => array(
			'file_regex' => '/jquery\.minicolors([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery Timepicker (jonthornton)'   => array(
			'file_regex'    => '/jquery\.timepicker([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/Jon Thornton/i',
		),
		'jQuery Timepicker (wvega)'         => array(
			'file_regex' => '/jquery\.timepicker([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|jquery-ui-timepicker([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery.scrollTo'                   => array(
			'file_regex' => '/jquery\.scrollTo([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery.modal'                      => array(
			'file_regex' => '/jquery\.modal([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery.mousewheel'                 => array(
			'file_regex' => '/jquery\.mousewheel([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery.BlockUI'                    => array(
			'file_regex' => '/jquery\.blockUI([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery.flot'                       => array(
			'file_regex' => '/jquery\.flot([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery Form'                       => array(
			'file_regex' => '/jquery\.form([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery Countdown'                  => array(
			'file_regex' => '/jquery\.countdown([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery FlexSlider'                 => array(
			'file_regex' => '/jquery\.flexslider([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery Nice Select'                => array(
			'file_regex' => '/jquery\.nice-select([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Splide'                            => array(
			'file_regex' => '/splide([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Lucide'                            => array(
			'file_regex' => '/lucide([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'tailwindcss'                       => array(
			'file_regex' => '/tailwind(css)?([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery.repeater'                   => array(
			'file_regex' => '/jquery\.repeater([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery Steps Plugin'               => array(
			'file_regex' => '/jquery\.steps([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Sticky Sidebar'                    => array(
			'file_regex' => '/jquery\.sticky-sidebar([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery Mask Plugin'                => array(
			'file_regex' => '/jquery\.mask([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery-confirm'                    => array(
			'file_regex' => '/jquery\.confirm([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|jquery-confirm([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jPlayer'                           => array(
			'file_regex' => '/jquery\.jplayer([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|jplayer\.playlist([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery-slimScroll'                 => array(
			'file_regex' => '/jquery\.slimscroll([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery-powertip'                   => array(
			'file_regex' => '/jquery\.powertip([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'tinyColorPicker'                   => array(
			'file_regex' => '/jqColorPicker([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'node-qrcode'                       => array(
			'file_regex'    => '/qrcode([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/QRCode=/i',
		),
		'Inputmask'                         => array(
			'file_regex' => '/jquery\.inputmask([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|inputmask([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery AutoLink'                   => array(
			'file_regex' => '/jquery\.autolink([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|jquery-autolink([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Bootstrap TouchSpin'               => array(
			'file_regex' => '/jquery\.bootstrap-touchspin([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'response.js'                       => array(
			'file_regex' => '/response([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'notyf.js'                          => array(
			'file_regex' => '/notyf([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'@twilio/voice-sdk'                 => array(
			'file_regex'    => '/twilio([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/@twilio\/voice-sdk\.js/i',
		),
		'apexcharts.js'                     => array(
			'file_regex' => '/apexcharts([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Apache ECharts'                    => array(
			'file_regex' => '/echarts([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'alertify.js'                       => array(
			'file_regex' => '/alertify([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'lazysizes'                         => array(
			'file_regex' => '/lazysizes([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Tippy.js'                          => array(
			'file_regex' => '/tippy-bundle([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|tippy([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Velocity'                          => array(
			'file_regex' => '/velocity([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Trumbowyg'                         => array(
			'file_regex' => '/trumbowyg([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'fullcalendar'                      => array(
			'file_regex'    => '/full-?calendar([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/FullCalendar Standard Bundle/i',
		),
		'plyr'                              => array(
			'file_regex' => '/plyr([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Start Bootstrap - SB Admin 2'      => array(
			'file_regex' => '/sb-admin-2([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Flickity'                          => array(
			'file_regex' => '/flickity([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'formBuilder'                       => array(
			'file_regex'    => '/form-builder([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|form-render([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/formbuilder\.online/i',
		),
		'Tooltipster'                       => array(
			'file_regex' => '/tooltipster([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Bootstrap 5 UI KIT'                => array(
			'file_regex' => '/mdb([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'International Telephone Input'     => array(
			'file_regex' => '/intlTelInput-jquery([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|intlTelInput([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|intl[-_]tel[-_]input([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jBox'                              => array(
			'file_regex' => '/jBox([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Signature Pad'                     => array(
			'file_regex' => '/signature_pad([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'SimpleMDE'                         => array(
			'file_regex' => '/simplemde([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'filepond'                          => array(
			'file_regex' => '/filepond([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Quill Rich Text Editor'            => array(
			'file_regex' => '/quill([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Konva'                             => array(
			'file_regex' => '/konva([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'chroma.js'                         => array(
			'file_regex' => '/chroma([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Canvas Confetti'                   => array(
			'file_regex' => '/confetti([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'three.js'                          => array(
			'file_regex' => '/three([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'ProgressBar.js'                    => array(
			'file_regex' => '/progressbar([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'medium-zoom'                       => array(
			'file_regex' => '/medium-zoom([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Summernote'                        => array(
			'file_regex' => '/summernote([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Web Font Loader'                   => array(
			'file_regex' => '/webfontloader([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery fontIconPicker'             => array(
			'file_regex' => '/(jquery\.)?fontIconPicker([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'MixItUp 3'                         => array(
			'file_regex' => '/(jquery\.)?mixitup([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'SmartMenus'                        => array(
			'file_regex' => '/smartmenus([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'socket.io'                         => array(
			'file_regex' => '/socket\.io([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Iframe-Resizer'                    => array(
			'file_regex' => '/iframeResizer\.contentWindow([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|iframeResizer([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jquery-circle-progress'            => array(
			'file_regex' => '/circle-progress([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Typed.js'                          => array(
			'file_regex' => '/typed([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'MediaElement'                      => array(
			'file_regex' => '/mediaelement([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'CKEditor 5'                        => array(
			'file_regex' => '/ckeditor([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Swipebox'                          => array(
			'file_regex' => '/jquery\.swipebox([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'PhotoSwipe'                        => array(
			'file_regex' => '/photoswipe([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'elFinder'                          => array(
			'file_regex' => '/elfinder([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Swagger UI'                        => array(
			'file_regex' => '/swagger-ui-?(bundle|standalone(-preset)?|es-bundle(-core)?)([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Tagify'                            => array(
			'file_regex' => '/tagify([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'toastr'                            => array(
			'file_regex' => '/toastr([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Toastify.js'                       => array(
			'file_regex' => '/toastify([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|toastify-js([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Parsley'                           => array(
			'file_regex' => '/parsley([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'RequireJS'                         => array(
			'file_regex' => '/require([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Savy'                              => array(
			'file_regex' => '/savy([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Owl Carousel'                      => array(
			'file_regex' => '/owl(\.carousel)?([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Swiper'                            => array(
			'file_regex' => '/swiper(-bundle)?([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'noUiSlider'                        => array(
			'file_regex' => '/nouislider([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'slick carousel'                    => array(
			'file_regex'    => '/slick([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/window\.Slick/i',
		),
		'Fuse.js'                           => array(
			'file_regex'    => '/fuse([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/Fuse\.js v/i',
		),
		'ion rangeSlider'                   => array(
			'file_regex' => '/ion\.rangeSlider([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'TinyMCE'                           => array(
			'file_regex' => '/tinymce([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|tinymceEditor([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Pickr'                             => array(
			'file_regex' => '/pickr([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'flatpickr'                         => array(
			'file_regex' => '/flatpickr([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Raphael'                           => array(
			'file_regex' => '/raphael([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'DOMPurify'                         => array(
			'file_regex' => '/purify([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'html2canvas'                       => array(
			'file_regex' => '/html2canvas([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'wp-color-picker-alpha'             => array(
			'file_regex' => '/wp-color-picker-alpha([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'vanilla-picker'                    => array(
			'file_regex' => '/vanilla-picker([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'vConsole'                          => array(
			'file_regex' => '/vconsole([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery LoadingOverlay'             => array(
			'file_regex'    => '/loadingoverlay([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/gasparesganga/i',
		),
		'anime.js'                          => array(
			'file_regex' => '/anime([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Numeral.js'                        => array(
			'file_regex'    => '/numeral([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/Adam Draper/i',
		),
		'virtual-select'                    => array(
			'file_regex' => '/virtual-select([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'highlight.js'                      => array(
			'file_regex' => '/highlight([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'PrismJS'                           => array(
			'file_regex' => '/prism([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'markdown-it'                       => array(
			'file_regex' => '/markdown-it([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'marked'                            => array(
			'file_regex' => '/marked([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'materialize'                       => array(
			'file_regex' => '/materialize([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Driver.js'                         => array(
			'file_regex'    => '/driver([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/driver-popover-btn-disabled/i',
		),
		'sugar'                             => array(
			'file_regex' => '/sugar([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Accrue.js'                         => array(
			'file_regex' => '/accrue([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|jquery\.accrue([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'accounting.js'                     => array(
			'file_regex' => '/accounting([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'malihu custom scrollbar'           => array(
			'file_regex' => '/jquery\.mCustomScrollbar([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'ScrollMagic'                       => array(
			'file_regex' => '/scrollmagic([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|debug\.addIndicators([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Vegas'                             => array(
			'file_regex' => '/vegas([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Leaflet'                           => array(
			'file_regex' => '/leaflet([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Lightbox2'                         => array(
			'file_regex'    => '/lightbox([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/Lokesh Dhakar/i',
		),
		'GLightbox'                         => array(
			'file_regex' => '/glightbox([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Glider.js'                         => array(
			'file_regex' => '/glider([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'The Ethers Project'                => array(
			'file_regex'    => '/ethers([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/global\.ethers/i',
		),
		'vimeo/player'                      => array(
			'file_regex'    => '/player([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/vimeo\/player/i',
		),
		'JSZip'                             => array(
			'file_regex' => '/jszip([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Morris.js'                         => array(
			'file_regex' => '/morris([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Shepherd'                          => array(
			'file_regex' => '/shepherd([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Foundation for Sites'              => array(
			'file_regex' => '/foundation([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Handlebars.js'                     => array(
			'file_regex' => '/handlebars([\.|-][\w]*)*\.js(?!\/)/i',
		),
		'Choices.js'                        => array(
			'file_regex'    => '/choices([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/choices\.js/',
		),
		'iziToast'                          => array(
			'file_regex' => '/iziToast([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jscolor.js'                        => array(
			'file_regex' => '/jscolor([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Howler.js'                         => array(
			'file_regex' => '/howler([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Custombox'                         => array(
			'file_regex' => '/custombox([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Sortable'                          => array(
			'file_regex' => '/sortable([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'UIkit'                             => array(
			'file_regex' => '/uikit([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'popperjs/core'                     => array(
			'file_regex' => '/popper([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Cleave-zen'                        => array(
			'file_regex' => '/cleave-zen([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'DataTables Searchpanes'            => array(
			'file_regex' => '/datatables.searchPanes([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'DataTables Buttons'                => array(
			'file_regex' => '/datatables.buttons([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'DataTables DateTime'               => array(
			'file_regex' => '/datatables.dateTime([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'DataTables Select'                 => array(
			'file_regex' => '/datatables.select([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'DataTables'                        => array(
			'file_regex' => '/(jquery-)?datatables?([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'pdfmake'                           => array(
			'file_regex' => '/pdfmake([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'html2pdf'                          => array(
			'file_regex' => '/html2pdf(\.bundle)?([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'sweetalert'                        => array(
			'file_regex' => '/sweetalert([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'sweetalert2'                       => array(
			'file_regex' => '/sweetalert2([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Isotope'                           => array(
			'file_regex' => '/isotope([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jQuery DateTimePicker xdsoft'      => array(
			'file_regex'    => '/jquery\.datetimepicker(\.full)?([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/xdsoft_next/i',
		),
		'SheetJS Community Edition'         => array(
			'file_regex'    => '/xlsx([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/SheetJS --/i',
		),
		'imagesLoaded'                      => array(
			'file_regex' => '/imagesLoaded([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Pusher JavaScript Library'         => array(
			'file_regex' => '/pusher([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'dropzone'                          => array(
			'file_regex' => '/dropzone([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jsPDF'                             => array(
			'file_regex' => '/jspdf\.?(umd|node|es)?([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'jsPDF-AutoTable'                   => array(
			'file_regex' => '/jspdf\.plugin\.autotable([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Chart.js'                          => array(
			'file_regex' => '/chart([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'chartjs-adapter-date-fns'          => array(
			'file_regex' => '/chartjs-adapter-date-fns([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'chartjs-adapter-luxon'             => array(
			'file_regex' => '/chartjs-adapter-luxon([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Chart.js Plugin Datalabels'        => array(
			'file_regex' => '/chartjs-plugin-datalabels([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'chartist'                          => array(
			'file_regex' => '/chartist([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'luxon'                             => array(
			'file_regex' => '/luxon([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'uFuzzy'                            => array(
			'file_regex' => '/uFuzzy(\.iife)?([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'c3js'                              => array(
			'file_regex' => '/c3([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
		),
		'Semantic UI'                       => array(
			'file_regex'    => '/semantic([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|(accordion|checkbox|api|dimmer|dropdown|embed|form|modal|nag|popup|progress|rating|search|shape|sidebar|site|sticky|tab|transition|video|visibility)([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/Semantic UI/i',
		),
		'DomPDF'                            => array(
			'file_regex' => '/dompdf\/version(?!\/)/i',
		),
		'mPDF'                              => array(
			'file_regex' => '/\/mpdf\.php(?!\/)/i',
		),
		'FPDF'                              => array(
			'file_regex' => '/\/fpdf\.php(?!\/)/i',
		),
		'tc-lib-pdf'                        => array(
			'file_regex' => '/\/tcpdf\.php(?!\/)/i',
		),
		'simple_html_dom'                   => array(
			'file_regex' => '/\/simple_html_dom\.php(?!\/)|\/simplehtmldom\.php(?!\/)/i',
		),
		'openpgp'                           => array(
			'file_regex' => '/\/openpgp\.php(?!\/)/i',
		),
		'Freemius'                          => array(
			'file_regex'    => '/\/start\.php(?!\/)/i',
			'content_regex' => '/freemius/i',
		),
		'TGM'                               => array(
			'file_regex' => '/\/class-tgm-plugin-activation\.php(?!\/)/i',
		),
		'Cherry Framework'                  => array(
			'file_regex' => '/\/cherry-core\.php(?!\/)/i',
		),
		'Redux Framework'                   => array(
			'file_regex'    => '/\/class\.redux-plugin\.php(?!\/)|\/redux-framework\.php(?!\/)|\/framework\.php(?!\/)/i',
			'content_regex' => '/redux/i',
		),
		'Codestar'                          => array(
			'file_regex'    => '/\/cs-framework\.php(?!\/)|\/codestar-framework\.php(?!\/)|\/framework\.php(?!\/)/i',
			'content_regex' => '/codestar/i',
		),
		'Appsero'                           => array(
			'file_regex'    => '/\/Client\.php(?!\/)/i',
			'content_regex' => '/Appsero Client/i',
		),
		'Kirki'                             => array(
			'file_regex' => '/\/kirki\.php(?!\/)/i',
		),
		'Meta Box'                          => array(
			'file_regex'    => '/\/meta-box\.php(?!\/)/i',
			'content_regex' => '/RWMB|metabox\.io/i',
		),
		'Stripe'                            => array(
			'file_regex' => '/\/Stripe\.php(?!\/)/i',
		),
		'CMB2'                              => array(
			'file_regex'    => '/\/init\.php(?!\/)/i',
			'content_regex' => '/Plugin Name:\s*CMB2/',
		),
		'Action Scheduler'                  => array(
			'file_regex' => '/\/action-scheduler\.php(?!\/)/i',
		),
		'WP Session Manager'                => array(
			'file_regex' => '/\/wp-session-manager\.php(?!\/)/i',
		),
		'ACF'                               => array(
			'file_regex' => '/\/acf\.php(?!\/)/i',
		),
		'Carbon Fields'                     => array(
			'file_regex' => '/\/carbon-fields-plugin\.php(?!\/)|\/carbon-fields\/config.php(?!\/)/i',
		),
		'Wisdom Plugin'                     => array(
			'file_regex' => '/\/class-plugin-usage-tracker\.php(?!\/)/i',
		),
		'Parsedown'                         => array(
			'file_regex' => '/\/parsedown\.php(?!\/)/i',
		),
		'OptionTree'                        => array(
			'file_regex' => '/\/ot-loader\.php(?!\/)/i',
		),
		'twilio-php'                        => array(
			'file_regex'    => '/\/VersionInfo\.php(?!\/)/i',
			'content_regex' => '/Twilio/i',
		),
		'Nusoap'                            => array(
			'file_regex' => '/\/nusoap\.php(?!\/)/i',
		),
		'Mustachephp'                       => array(
			'file_regex'    => '/\/Engine\.php(?!\/)/i',
			'content_regex' => '/Mustache\.php/i',
		),
		'Winter MVC'                        => array(
			'file_regex'    => '/\/init\.php(?!\/)/i',
			'content_regex' => '/Winter_MVC/i',
		),
		'SimpleXLS'                         => array(
			'file_regex' => '/\/simplexlsx\.php(?!\/)/i',
		),
		'Handsontable'                      => array(
			'file_regex'    => '/\.js(?!\/)/i',
			'content_regex' => '/exports\.Handsontable/i',
		),
		'Symfony Process'                   => array(
			'file_regex'    => '/\/Process\.php(?!\/)/i',
			'content_regex' => '/Symfony\\\\Component\\\\Process/i',
		),
		'Adminer'                           => array(
			'file_regex'    => '/([\.|\-][\w]*)*\.php(?!\/)/i',
			'content_regex' => '/adminer\(\)/i',
		),
		'scrollUp'                          => array(
			'file_regex'    => '/\.js(?!\/)/i',
			'content_regex' => '/scrollup v|fn\.scrollUp|button\.back-to-top/i',
		),

		/******************** License issues */

		'TinyMCE (non-GPL)'                 => array(
			'file_regex'    => '/tinymce([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|tinymceEditor([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/license_key\s*:\s*["|\'](?!gpl)[A-Za-z0-9]+["|\']/i',
			'issue'         => 'license',
		),
		'GSAP / GreenSock'                  => array(
			'file_regex'    => '/\.js(?!\/)/i',
			'content_regex' => '/greensock\.com|gsap\.com/i',
			'issue'         => 'license',
		),
		'WOW.js (matthieua)'                => array(
			'file_regex'    => '/wow([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/WOW - v/i',
			'issue'         => 'license',
		),
		'WOW.js (graingert)'                => array(
			'file_regex'    => '/wow([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/wowjs\.uk/i',
			'issue'         => 'license',
		),
		'CanvasJS Chart'                    => array(
			'file_regex'    => '/\.js(?!\/)/i',
			'content_regex' => '/CanvasJS Chart|window\.CanvasJS\.Chart/i',
			'issue'         => 'license',
		),
		'Kendo UI'                          => array(
			'file_regex'    => '/\.js(?!\/)/i',
			'content_regex' => '/kendo-ui|KendoLicensing/i',
			'issue'         => 'license',
		),
		'amCharts'                          => array(
			'file_regex'    => '/\.js(?!\/)/i',
			'content_regex' => '/amcharts\.com/i',
			'issue'         => 'license',
		),
		'Highcharts'                        => array(
			'file_regex'    => '/\.(js|php)(?!\/)/i',
			'content_regex' => '/code\.highcharts\.com|Highcharts\.Chart/i',
			'issue'         => 'license',
		),
		'LightningChart'                    => array(
			'file_regex'    => '/\.js(?!\/)/i',
			'content_regex' => '/lightningChart/',
			'issue'         => 'license',
		),
		'Authorize.Net PHP SDK'             => array(
			'file_regex'    => '/classmap([\.|\-][\w]*)*\.php(?!\/)|ANetEnvironment([\.|\-][\w]*)*\.php(?!\/)|LogFactory([\.|\-][\w]*)*\.php(?!\/)/i',
			'content_regex' => '/net\\\\authorize|AUTHORIZENET_/',
			'issue'         => 'license',
		),
		'RelativePath'                      => array(
			'file_regex' => '/RelativePath\.php(?!\/)/i',
			'issue'      => 'license',
		),
		'lightGallery'                      => array(
			'file_regex'    => '/lightgallery([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|lg-zoom([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|lg-video-thumbnail([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|lg-video([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|lg-thumbnail([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|lg-share([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|lg-rotate([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|lg-relative-caption([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|lg-pager([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|lg-medium-zoom([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|lg-hash([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|lg-fullscreen([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|lg-comment([\.|\-|_][\w]*)*\.js(?!\/)(?!on)|lg-autoplay([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/lightgalleryjs/i',
			'issue'         => 'license',
		),

		/******************** Pro / Premium */

		'Daypilot Pro'                      => array(
			'file_regex'    => '/daypilot-all([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/DayPilot Pro/i',
			'issue'         => 'pro',
		),
		'fullcalendar Premium'              => array(
			'file_regex'    => '/full-?calendar([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/FullCalendar Premium Bundle/i',
			'issue'         => 'pro',
		),
		'ACF PRO'                           => array(
			'file_regex'    => '/\/acf\.php(?!\/)/i',
			'content_regex' => '/Plugin Name:\s*Advanced Custom Fields PRO/',
			'issue'         => 'pro',
		),
		'Font Awesome Pro'                  => array(
			'file_regex'    => '/\.css(?!\/)/i',
			'content_regex' => '/(?<!["\'])Font Awesome ([0-9]+) Pro/i',
			'issue'         => 'pro',
		),

		/******************** Deprecated */

		'jQuery Cookie'                     => array(
			'file_regex' => '/jquery\.cookie([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'issue'      => 'deprecated',
		),
		'jQuery Chosen'                     => array(
			'file_regex' => '/chosen\.jquery([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'issue'      => 'deprecated',
		),
		'gmaps.js'                          => array(
			'file_regex'    => '/gmaps([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'content_regex' => '/Gustavo Leon/i',
			'issue'         => 'deprecated',
		),
		'AngularJS'                         => array(
			'file_regex' => '/angular([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'issue'      => 'deprecated',
		),
		'Masked Input Plugin for jQuery'    => array(
			'file_regex' => '/jquery.maskedinput([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'issue'      => 'deprecated',
		),
		'Fine Uploader'                     => array(
			'file_regex' => '/jquery.fine-uploader([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'issue'      => 'deprecated',
		),
		'Cleave.js'                         => array(
			'file_regex' => '/cleave([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'issue'      => 'deprecated',
		),
		'Adipoli jQuery Image Hover Plugin' => array(
			'file_regex' => '/jquery\.adipoli([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'issue'      => 'deprecated',
		),
		'PHP QR Code'                       => array(
			'file_regex' => '/phpqrcode\/phpqrcode\.php(?!\/)/i',
			'issue'      => 'deprecated',
		),
		'Zebra Form'                        => array(
			'file_regex' => '/\/Zebra_Form\.php(?!\/)/i',
			'issue'      => 'deprecated',
		),
		'CSSTidy'                           => array(
			'file_regex'    => '/(?<!(Directive|yleBlocks))\.php(?!\/)/i',
			'content_regex' => '/CSSTidy/i',
			'issue'         => 'deprecated',
		),
		'Magnific Popup'                    => array(
			'file_regex' => '/magnific-popup(\.min)?\.js(?!\/)/i',
			'issue'      => 'deprecated',
		),
		'NOTY'                              => array(
			'file_regex' => '/noty([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'issue'      => 'deprecated',
		),
		'skrollr'                           => array(
			'file_regex' => '/skrollr([\.|\-|_][\w]*)*\.js(?!\/)(?!on)/i',
			'issue'      => 'deprecated',
		),
		'TimThumb'                          => array(
			'file_regex'    => '/([\.|\-][\w]*)*\.php(?!\/)/i',
			'content_regex' => '/TimThumb by /i',
			'issue'         => 'deprecated',
		),
		'WP-MVC'                            => array(
			'file_regex'    => '/(wpmvc|mvc_loader)\.php/i',
			'content_regex' => '/mvc_/i',
			'issue'         => 'deprecated',
		),
		'Tareq WordPress Settings API'      => array(
			'file_regex'    => '/([\.|\-][\w]*)*\.php(?!\/)/i',
			'content_regex' => '/weDevs Settings API wrapper class/i',
			'issue'         => 'deprecated',
		),
		'HD WordPress Settings API'         => array(
			'file_regex'    => '/class-hd-(wp-settings-api|html-helper)\.php/i',
			'content_regex' => '/harishdasari/i',
			'issue'         => 'deprecated',
		),
		'VAFPress Framework'                => array(
			'file_regex'    => '/\/bootstrap\.php(?!\/)/i',
			'content_regex' => '/vp_ajax_wrapper/i',
			'issue'         => 'deprecated',
		),
		'Titan Framework'                   => array(
			'file_regex'    => '/\/titan-framework\.php(?!\/)/i',
			'content_regex' => '/TF_VERSION/i',
			'issue'         => 'deprecated',
		),
		'ZeroClipboard'                     => array(
			'file_regex'    => '/\/ZeroClipboard\.js(?!\/)/i',
			'content_regex' => '/ZeroClipboard/i',
			'issue'         => 'deprecated',
		),
		'flowplayer'                        => array(
			'file_regex'    => '/\/flowplayer\.js(?!\/)/i',
			'content_regex' => '/flowplayer\.com/i',
			'issue'         => 'deprecated',
		),

		/******************** Updaters */

		'WP_GitHub_Updater'                 => array(
			'file_regex'    => '/\/updater\.php(?!\/)/i',
			'content_regex' => '/WP_GitHub_Updater|WPGitHubUpdater/i',
			'issue'         => 'updater',
		),
		'EDD_SL_Plugin_Updater'             => array(
			'file_regex' => '/\/EDD_SL_Plugin_Updater\.php(?!\/)/i',
			'issue'      => 'updater',
		),
		'Plugin Update Checker Library'     => array(
			'file_regex'    => '/([\.|\-][\w]*)*\.php(?!\/)/i',
			'content_regex' => '/Plugin Update Checker Library|PluginUpdateChecker|YahnisElsts\\\\PluginUpdateChecker/i',
			'issue'         => 'updater',
		),
	);

	/**
	 * Gets the categories for the check.
	 *
	 * Every check must have at least one category.
	 *
	 * @since 2.0.0
	 *
	 * @return array The categories for the check.
	 */
	public function get_categories() {
		return array( Check_Categories::CATEGORY_PLUGIN_REPO );
	}

	/**
	 * Amends the given result by running the check on the given list of files.
	 *
	 * @since 2.0.0
	 *
	 * @param Check_Result $result The check result to amend, including the plugin context to check.
	 * @param array        $files  List of absolute file paths.
	 *
	 * @throws Exception Thrown when the check fails with a critical error (unrelated to any errors detected as part of
	 *                   the check).
	 */
	protected function check_files( Check_Result $result, array $files ) {
		$this->look_for_third_party_libraries( $result, $files );
	}

	/**
	 * Looks for known third-party libraries and amends the given result with a warning if found.
	 *
	 * @since 2.0.0
	 *
	 * @param Check_Result $result The check result to amend, including the plugin context to check.
	 * @param array        $files  List of absolute file paths.
	 */
	protected function look_for_third_party_libraries( Check_Result $result, array $files ) {
		$this->look_for_libraries(
			$result,
			$files,
			self::THIRD_PARTY_LIBRARIES
		);
	}

	/**
	 * Looks for libraries matching the given definitions and amends the result with warnings.
	 *
	 * @since 2.0.0
	 *
	 * @param Check_Result $result    The check result to amend.
	 * @param array        $files     List of absolute file paths.
	 * @param array        $libraries Library definitions with 'file_regex', optional 'content_regex', and optional 'issue'.
	 */
	private function look_for_libraries( Check_Result $result, array $files, array $libraries ) {
		foreach ( $libraries as $library_name => $library ) {
			$matched_files = self::filter_files_by_regex( $files, $library['file_regex'] );

			if ( empty( $matched_files ) ) {
				continue;
			}

			foreach ( $matched_files as $file ) {
				// If a content regex is specified, verify the file contents match.
				if ( ! empty( $library['content_regex'] ) ) {
					$content_match = self::file_preg_match( $library['content_regex'], array( $file ) );
					if ( false === $content_match ) {
						continue;
					}
				}

				$issue = isset( $library['issue'] ) ? $library['issue'] : '';

				switch ( $issue ) {
					case 'license':
					case 'pro':
						$message = sprintf(
							/* translators: %s: library name */
							__( 'Detected library with license issues: %s. This library may not be GPL-compatible or includes a pro/premium version that is not permitted.', 'plugin-check' ),
							$library_name
						);
						$code     = 'license_issue_library_detected';
						$severity = 7;
						break;

					case 'deprecated':
						$message = sprintf(
							/* translators: %s: library name */
							__( 'Deprecated library detected: %s. This library is no longer maintained and should be replaced with an actively maintained alternative.', 'plugin-check' ),
							$library_name
						);
						$code     = 'deprecated_library_detected';
						$severity = 5;
						break;

					case 'updater':
						$message = sprintf(
							/* translators: %s: library name */
							__( 'Plugin updater library detected: %s. Plugins may not send executable code via third-party systems.', 'plugin-check' ),
							$library_name
						);
						$code     = 'updater_library_detected';
						$severity = 7;
						break;

					default:
						$message = sprintf(
							/* translators: %s: library name */
							__( 'Third-party library detected: %s. Ensure this library is up to date and GPL-compatible.', 'plugin-check' ),
							$library_name
						);
						$code     = 'third_party_library_detected';
						$severity = 3;
						break;
				}

				$this->add_result_warning_for_file(
					$result,
					$message,
					$code,
					$file,
					0,
					0,
					'',
					$severity
				);
			}
		}
	}

	/**
	 * Gets the description for the check.
	 *
	 * Every check must have a short description explaining what the check does.
	 *
	 * @since 2.0.0
	 *
	 * @return string Description.
	 */
	public function get_description(): string {
		return __( 'Detects known third-party libraries that may need review for version currency and license compatibility.', 'plugin-check' );
	}

	/**
	 * Gets the documentation URL for the check.
	 *
	 * Every check must have a URL with further information about the check.
	 *
	 * @since 2.0.0
	 *
	 * @return string The documentation URL.
	 */
	public function get_documentation_url(): string {
		return __( 'https://developer.wordpress.org/plugins/wordpress-org/common-issues/#libraries-already-in-core', 'plugin-check' );
	}
}
