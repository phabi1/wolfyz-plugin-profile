(function (blocks, blockEditor, components, element, i18n) {
  var el = element.createElement;
  var InspectorControls = blockEditor.InspectorControls;
  var useBlockProps = blockEditor.useBlockProps;
  var PanelBody = components.PanelBody;
  var TextControl = components.TextControl;
  var SelectControl = components.SelectControl;
  var __ = i18n.__;

  blocks.registerBlockType('wolf/profile-button', {
    edit: function (props) {
      var attrs = props.attributes;
      var side = attrs.side === 'left' ? 'left' : 'right';

      return el(
        element.Fragment,
        null,
        el(
          InspectorControls,
          null,
          el(
            PanelBody,
            { title: __('Bouton Mon espace', 'wolf-profile'), initialOpen: true },
            el(TextControl, {
              label: __('Texte du bouton', 'wolf-profile'),
              value: attrs.label || '',
              onChange: function (value) {
                props.setAttributes({ label: value });
              }
            }),
            el(SelectControl, {
              label: __('Bord de l\'écran', 'wolf-profile'),
              value: side,
              options: [
                { label: __('Droite', 'wolf-profile'), value: 'right' },
                { label: __('Gauche', 'wolf-profile'), value: 'left' }
              ],
              onChange: function (value) {
                props.setAttributes({ side: value });
              }
            })
          )
        ),
        el(
          'div',
          useBlockProps(),
          el(
            'span',
            { className: 'wolf-profile-button wolf-profile-button--' + side + ' wp-element-button is-editor-preview' },
            attrs.label || __('Mon espace', 'wolf-profile')
          ),
          el('p', null, __('Sur le site, ce bouton est fixé sur le bord de l\'écran et mène à la page profil.', 'wolf-profile'))
        )
      );
    },
    save: function () {
      return null;
    }
  });
})(window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.i18n);
