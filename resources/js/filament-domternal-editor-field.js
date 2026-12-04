import { BubbleMenu, Placeholder, StarterKit } from '@domternal/core'
import { DomternalBubbleMenu, DomternalEditor, DomternalToolbar } from '@domternal/vanilla'

export default function domternalEditorComponent({
    state,
    isDisabled = false,
    outputFormat = 'html',
    placeholder = null,
    preset = 'classic',
    hasToolbar = true,
    toolbarLayout = null,
    hasBubbleMenu = true,
    hasDarkMode = true,
}) {
    // ponytail: instances live outside Alpine's reactive proxy; ProseMirror breaks when proxied.
    let editor = null
    let toolbar = null
    let bubbleMenu = null
    let observer = null

    return {
        state,

        init() {
            const extensions = [StarterKit]

            if (placeholder) {
                extensions.push(Placeholder.configure({ placeholder }))
            }

            if (hasBubbleMenu) {
                extensions.push(BubbleMenu)
            }

            editor = new DomternalEditor(this.$refs.editor, {
                extensions,
                content: this.state ?? '',
                editable: !isDisabled,
                preset,
                outputFormat,
                onUpdate: () => {
                    this.state = this.output()
                },
            })

            if (hasToolbar) {
                toolbar = new DomternalToolbar(this.$refs.toolbar, {
                    editor: editor.editor,
                    ...(toolbarLayout ? { layout: toolbarLayout } : {}),
                })
            }

            if (hasBubbleMenu) {
                bubbleMenu = new DomternalBubbleMenu(this.$refs.bubbleMenu, { editor: editor.editor })
            }

            this.$watch('state', (value) => {
                // Skip echoes of our own updates; only external changes (e.g. $set from Livewire) reset content.
                if (JSON.stringify(value ?? null) === JSON.stringify(this.output())) {
                    return
                }

                editor.setContent(value ?? '')
            })

            if (hasDarkMode) {
                const html = document.documentElement
                const sync = () => this.$root.classList.toggle('dm-theme-dark', html.classList.contains('dark'))

                sync()
                observer = new MutationObserver(sync)
                observer.observe(html, { attributes: true, attributeFilter: ['class'] })
            }
        },

        output() {
            if (!editor || editor.isEmpty) {
                return null
            }

            return outputFormat === 'json' ? editor.jsonContent : editor.htmlContent
        },

        destroy() {
            observer?.disconnect()
            bubbleMenu?.destroy()
            toolbar?.destroy()
            editor?.destroy()
        },
    }
}
