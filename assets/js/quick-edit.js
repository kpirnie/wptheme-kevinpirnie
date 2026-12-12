(function (editor, labels) {
    const openQuickEdit = editor.edit;

    editor.edit = function (post) {
        const result = openQuickEdit.apply(this, arguments);
        const postId = typeof post === 'object' ? this.getId(post) : post;
        const row = document.getElementById('edit-' + postId);
        const source = document.getElementById('inline_' + postId)?.querySelector('.kpt-inline-excerpt');
        const tagField = row?.querySelector('textarea[data-wp-taxonomy="post_tag"]')?.closest('.inline-edit-tags-wrap');
        const column = row?.querySelector('.inline-edit-col-right .inline-edit-col');

        const socialField = row?.querySelector('[data-kpt-social-select]');
        if (socialField) {
            const status = document.getElementById('post-' + postId)?.querySelector('[data-kpt-social-posted]');
            const savedValue = status?.dataset.kptSocialPosted ?? '';
            socialField.value = savedValue;

            // send a social status only when it changes in this edit
            socialField.addEventListener('change', () => {
                socialField.name = socialField.value === savedValue ? '' : 'kpt_social_posted';
            });
        }

        if (!source || (!tagField && !column)) {
            return result;
        }

        // only change the open Quick Edit row, leaving the Bulk Edit template intact
        const field = document.createElement('div');
        field.className = 'inline-edit-tags-wrap';
        const label = document.createElement('label');
        label.className = 'inline-edit-tags';
        const title = document.createElement('span');
        title.className = 'title';
        title.textContent = labels.excerptLabel;
        const input = document.createElement('textarea');
        input.name = 'kpt_quick_excerpt';
        input.rows = 4;
        input.cols = 22;
        input.value = JSON.parse(source.textContent || '""');

        label.append(title, input);
        field.append(label);
        if (tagField) {
            tagField.replaceWith(field);
        } else {
            column.append(field);
        }

        return result;
    };
})(window.inlineEditPost, window.kptQuickEdit);
