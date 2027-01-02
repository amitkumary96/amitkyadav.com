wp.domReady(() => {
    const { post, category } = window.amitStart;
    const editor = wp.data.select('core/editor');
    const initialize = () => {
        if (Number(editor.getCurrentPostId()) !== post || !editor.getCurrentPost()?.id) return;
        unsubscribe();
        if (editor.getCurrentPost().status === 'auto-draft') {
            wp.data.dispatch('core/editor').editPost({ categories: [category] });
        }
    };
    const unsubscribe = wp.data.subscribe(initialize, 'core/editor');
    initialize();
});
