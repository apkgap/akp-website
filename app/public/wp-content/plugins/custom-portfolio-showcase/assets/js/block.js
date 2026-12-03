(function (blocks, element, serverSideRender, blockEditor, components) {
	'use strict';

	var el = element.createElement;
	var useBlockProps = blockEditor.useBlockProps;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelBody = components.PanelBody;
	var RangeControl = components.RangeControl;

	blocks.registerBlockType('cps/portfolio-grid', {
		edit: function (props) {
			var attributes = props.attributes;
			return el(
				'div',
				useBlockProps(),
				el(
					InspectorControls,
					null,
					el(
						PanelBody,
						{ title: 'Portfolio' },
						el(RangeControl, {
							label: 'Columns',
							min: 2,
							max: 4,
							value: attributes.columns,
							onChange: function (value) { props.setAttributes({ columns: value }); }
						}),
						el(RangeControl, {
							label: 'Per page',
							min: 1,
							max: 24,
							value: attributes.perPage,
							onChange: function (value) { props.setAttributes({ perPage: value }); }
						})
					)
				),
				el(serverSideRender, {
					block: 'cps/portfolio-grid',
					attributes: attributes
				})
			);
		},
		save: function () {
			return null;
		}
	});
})(window.wp.blocks, window.wp.element, window.wp.serverSideRender, window.wp.blockEditor, window.wp.components);
