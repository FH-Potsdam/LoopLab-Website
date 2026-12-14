window.panel.plugin("woven/writer-addons", {
  writerNodes: {
    fancylink: {
      get button() {
        return { id: "styledlink", icon: "url", label: "Styled Link" };
      },

      commands({ type, utils, schema }) {
        const toggle = utils.toggleBlockType(type, schema.nodes.paragraph);

        return () => {
          const dangerous = (url) => /^(javascript|vbscript|data):/i.test(url);
          const { state } = this.editor.view;
          const current = utils.getNodeAttrs(state, type);
          const hasLink = current.href != null;

          window.panel.dialog.open({
            component: "k-link-dialog",
            props: {
              fields: {
                href: { label: "URL", type: "link", icon: "url" },
                target: {
                  label: "Open in new window",
                  type: "toggle",
                  text: ["No", "Yes"],
                },
              },
              value: hasLink
                ? { href: current.href, target: current.target === "_blank" }
                : {},
            },
            on: {
              cancel: () => this.editor.focus(),
              submit: (values) => {
                window.panel.dialog.close();

                if (dangerous(values.href)) return;

                const { state, dispatch } = this.editor.view;
                const { $from } = state.selection;

                let parentPos = null;
                for (let i = $from.depth; i > 0; i--) {
                  if ($from.node(i).type === type) {
                    parentPos = $from.before(i);
                    break;
                  }
                }

                if (!values.href?.length) {
                  if (parentPos != null) {
                    toggle(state, dispatch);
                  }
                  return;
                }

                const attrs = { href: values.href, target: values.target };

                if (parentPos != null) {
                  dispatch(state.tr.setNodeMarkup(parentPos, null, attrs));
                } else {
                  utils.setBlockType(type, attrs)(state, dispatch);
                }

                this.editor.focus();
              },
            },
          });
        };
      },

      get name() {
        return "styledlink";
      },

      plugins({ type }) {
        return [
          {
            props: {
              handleClick: (view, pos, event) => {
                if (event.altKey !== true) return false;
                const $pos = view.state.doc.resolve(pos);
                for (let i = $pos.depth; i > 0; i--) {
                  const node = $pos.node(i);
                  if (node.type === type && node.attrs.href) {
                    event.stopPropagation();
                    window.open(node.attrs.href, node.attrs.target || "_blank");
                    return true;
                  }
                }
              },
            },
          },
        ];
      },

      get schema() {
        return {
          attrs: {
            href: { default: null },
            target: { default: null },
          },
          content: "inline*",
          group: "block",
          defining: true,
          draggable: true,
          parseDOM: [
            {
              tag: "a.link",
              priority: 60,
              getAttrs: (dom) => ({
                href: dom.getAttribute("href"),
                target: dom.getAttribute("target"),
              }),
            },
          ],
          toDOM: (node) => {
            const attrs = { class: "link" };
            if (node.attrs.href) attrs.href = node.attrs.href;
            if (node.attrs.target) attrs.target = node.attrs.target;
            return ["a", attrs, 0];
          },
        };
      },
    },

    fancybutton: {
      get button() {
        return { id: "fancybutton", icon: "code", label: "Fancy Button" };
      },

      commands({ type, utils, schema }) {
        const toggle = utils.toggleBlockType(type, schema.nodes.paragraph);

        return () => {
          const dangerous = (url) => /^(javascript|vbscript|data):/i.test(url);
          const { state } = this.editor.view;
          const current = utils.getNodeAttrs(state, type);
          const hasLink = current.href != null;

          window.panel.dialog.open({
            component: "k-link-dialog",
            props: {
              fields: {
                href: { label: "URL", type: "link", icon: "url" },
                target: {
                  label: "Open in new window",
                  type: "toggle",
                  text: ["No", "Yes"],
                },
              },
              value: hasLink
                ? { href: current.href, target: current.target === "_blank" }
                : {},
            },
            on: {
              cancel: () => this.editor.focus(),
              submit: (values) => {
                window.panel.dialog.close();

                if (dangerous(values.href)) return;

                const { state, dispatch } = this.editor.view;
                const { $from } = state.selection;

                let parentPos = null;
                for (let i = $from.depth; i > 0; i--) {
                  if ($from.node(i).type === type) {
                    parentPos = $from.before(i);
                    break;
                  }
                }

                if (!values.href?.length) {
                  if (parentPos != null) {
                    toggle(state, dispatch);
                  }
                  return;
                }

                const attrs = { href: values.href, target: values.target };

                if (parentPos != null) {
                  dispatch(state.tr.setNodeMarkup(parentPos, null, attrs));
                } else {
                  utils.setBlockType(type, attrs)(state, dispatch);
                }

                this.editor.focus();
              },
            },
          });
        };
      },

      get name() {
        return "fancybutton";
      },

      plugins({ type }) {
        return [
          {
            props: {
              handleClick: (view, pos, event) => {
                if (event.altKey !== true) return false;
                const $pos = view.state.doc.resolve(pos);
                for (let i = $pos.depth; i > 0; i--) {
                  const node = $pos.node(i);
                  if (node.type === type && node.attrs.href) {
                    event.stopPropagation();
                    window.open(node.attrs.href, node.attrs.target || "_blank");
                    return true;
                  }
                }
              },
            },
          },
        ];
      },

      get schema() {
        return {
          attrs: {
            href: { default: null },
            target: { default: null },
          },
          content: "inline*",
          group: "block",
          defining: true,
          draggable: true,
          parseDOM: [
            {
              tag: "a.button.primary",
              priority: 60,
              getAttrs: (dom) => ({
                href: dom.getAttribute("href"),
                target: dom.getAttribute("target"),
              }),
            },
          ],
          toDOM: (node) => {
            const attrs = { class: "button primary" };
            if (node.attrs.href) attrs.href = node.attrs.href;
            if (node.attrs.target) attrs.target = node.attrs.target;
            return ["a", attrs, 0];
          },
        };
      },
    },
  },
});
