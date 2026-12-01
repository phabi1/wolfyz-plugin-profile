(function (blocks, blockEditor, components, element, i18n) {
  var el = element.createElement;
  var InspectorControls = blockEditor.InspectorControls;
  var useBlockProps = blockEditor.useBlockProps;
  var PanelBody = components.PanelBody;
  var TextControl = components.TextControl;
  var __ = i18n.__;

  blocks.registerBlockType('wolf/profile', {
    edit: function (props) {
      var attrs = props.attributes;

      return el(
        element.Fragment,
        null,
        el(
          InspectorControls,
          null,
          el(
            PanelBody,
            { title: __('Parametres Wolf Profil', 'wolf-profile'), initialOpen: true },
            el(TextControl, {
              label: __('Message si non connecte', 'wolf-profile'),
              value: attrs.loginMessage || '',
              onChange: function (value) {
                props.setAttributes({ loginMessage: value });
              }
            }),
            el(TextControl, {
              label: __('Message si aucune section', 'wolf-profile'),
              value: attrs.emptyMessage || '',
              onChange: function (value) {
                props.setAttributes({ emptyMessage: value });
              }
            })
          )
        ),
        el(
          'div',
          useBlockProps({ className: 'wolf-profile' }),
          el('h3', null, __('Espace profil', 'wolf-profile')),
          el('p', null, __('Les sections fournies par les plugins Wolf (filtre wolf_profile_blocks) sont affichees ici pour l\'utilisateur connecte.', 'wolf-profile'))
        )
      );
    },
    save: function () {
      return null;
    }
  });
})(window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.i18n);
