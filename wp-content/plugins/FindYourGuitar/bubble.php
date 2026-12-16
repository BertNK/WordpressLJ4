<?php

if (!defined('ABSPATH')) {
    exit;
}

// WordPress prints the bubble at the end of the page.
$fyg_frontend_hook = 'wp_footer';

add_action($fyg_frontend_hook, function () {
    $settings = get_option('fyg_settings', array());
    $default_theme = is_array($settings) && isset($settings['theme']) && $settings['theme'] === 'dark' ? 'dark' : 'light';
    $fyg_guitar_styles = fyg_get_guitar_styles();
    $fyg_guitar_images = get_option('fyg_guitar_images', array());
    foreach ($fyg_guitar_styles as &$style) {
        $image_id = isset($fyg_guitar_images[$style['key']]) ? absint($fyg_guitar_images[$style['key']]) : 0;
        $style['image'] = $image_id ? (wp_get_attachment_image_url($image_id, 'medium') ?: '') : '';
    }
    unset($style);
    ?>
    <style>
        #fyg-chat-button {
            position: fixed;
            right: 20px;
            bottom: 20px;
            width: 56px;
            height: 56px;
            border: 0;
            border-radius: 8px;
            background: #222;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
            z-index: 99999;
        }
        .fyg-shortcode-trigger {
            padding: 10px 16px;
            border: 0;
            border-radius: 6px;
            background: #222;
            color: #fff;
            font: inherit;
            cursor: pointer;
        }
        #fyg-chat-panel {
            position: fixed;
            right: 20px;
            bottom: 88px;
            width: min(360px, calc(100vw - 32px));
            max-height: min(560px, calc(100vh - 120px));
            overflow-y: auto;
            padding: 20px;
            box-sizing: border-box;
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.18);
            z-index: 99999;
            color: #222;
            font: 16px/1.45 sans-serif;
        }
        #fyg-chat-panel[hidden] { display: none; }
        #fyg-chat-panel.fyg-theme-dark { background: #222; border-color: #555; color: #fff; }
        #fyg-chat-panel.fyg-theme-dark .fyg-group-choice,
        #fyg-chat-panel.fyg-theme-dark .fyg-shape-choice,
        #fyg-chat-panel.fyg-theme-dark .fyg-action { background: #333; border-color: #666; color: #fff; }
        #fyg-chat-panel.fyg-theme-dark .fyg-shape-choice[aria-pressed="true"],
        #fyg-chat-panel.fyg-theme-dark .fyg-action-primary { background: #555; }
        #fyg-chat-panel.fyg-theme-dark .fyg-link { color: #fff; }
        #fyg-chat-panel.fyg-theme-dark .fyg-picture-placeholder { background: #444; color: #fff; }
        .fyg-panel-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
        .fyg-theme-toggle { border: 1px solid #999; border-radius: 50%; width: 38px; height: 38px; background: transparent; color: inherit; font-size: 21px; cursor: pointer; }
        #fyg-chat-panel.fyg-theme-dark .fyg-theme-toggle { border-color: #888; color: #fff; }
        .fyg-model-image { display: block; width: 100%; max-height: 180px; object-fit: contain; margin-bottom: 10px; }
        #fyg-chat-panel h2 { margin: 0 0 8px; font-size: 21px; }
        #fyg-chat-panel p { margin: 0 0 14px; }
        .fyg-group-list, .fyg-shape-list { display: grid; gap: 8px; }
        .fyg-group-choice, .fyg-shape-choice, .fyg-action {
            display: block;
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #bbb;
            border-radius: 6px;
            background: #fff;
            color: #222;
            text-align: left;
            font: inherit;
            cursor: pointer;
        }
        .fyg-group-choice:hover, .fyg-shape-choice:hover { border-color: #222; }
        .fyg-shape-choice[aria-pressed="true"] { border: 2px solid #222; background: #f2f2f2; }
        .fyg-link { display: inline-block; margin-top: 12px; color: #222; text-decoration: underline; cursor: pointer; }
        .fyg-actions { display: flex; gap: 8px; margin-top: 14px; }
        .fyg-action { text-align: center; }
        .fyg-action-primary { background: #222; color: #fff; }
        .fyg-action:disabled { opacity: .45; cursor: not-allowed; }
        .fyg-budget-select { width: 100%; padding: 10px; border: 1px solid #bbb; border-radius: 6px; font: inherit; }
        #fyg-chat-panel.fyg-theme-dark .fyg-budget-select { background: #333; color: #fff; border-color: #666; }
        .fyg-shape-card { margin-top: 12px; padding: 12px; border: 1px solid #ddd; border-radius: 8px; }
        .fyg-picture-placeholder { display: grid; min-height: 90px; margin-bottom: 10px; place-items: center; background: #eee; color: #555; border-radius: 5px; }
        .fyg-shape-card h3 { margin: 0 0 6px; font-size: 17px; }
        .fyg-shape-card p { margin: 5px 0; }
        .fyg-count { margin-top: 8px !important; color: #555; font-size: 14px; }
    </style>

    <div id="fyg-chat-panel" class="fyg-theme-<?php echo esc_attr($default_theme); ?>" data-default-theme="<?php echo esc_attr($default_theme); ?>" hidden>
        <div class="fyg-panel-header">
            <strong>Find Your Guitar</strong>
            <button type="button" class="fyg-theme-toggle" id="fyg-theme-toggle" aria-label="Switch to dark mode" title="Switch theme">☾</button>
        </div>
        <section id="fyg-group-step">
            <h2>Choose a guitar group</h2>
            <p>First, choose the kind of guitar you’re interested in.</p>
            <div class="fyg-group-list">
                <button class="fyg-group-choice" type="button" data-group="electric">Electric</button>
                <button class="fyg-group-choice" type="button" data-group="acoustic">Acoustic</button>
                <button class="fyg-group-choice" type="button" data-group="acoustic-electric">Acoustic-electric</button>
            </div>
            <a class="fyg-link" id="fyg-unsure-link" href="#">I’m not sure — show me all</a>
        </section>

        <section id="fyg-shape-step" hidden>
            <h2>Pick up to three shapes</h2>
            <p>Choose the styles you like. These are starter suggestions, not a final match yet.</p>
            <p class="fyg-count" id="fyg-selection-count">0 of 3 selected</p>
            <div class="fyg-shape-list" id="fyg-shape-list"></div>
            <div class="fyg-actions">
                <button class="fyg-action" id="fyg-back-button" type="button">Back</button>
                <button class="fyg-action fyg-action-primary" id="fyg-to-budget" type="button" disabled>Continue</button>
            </div>
        </section>

        <section id="fyg-budget-step" hidden>
            <h2>What is your maximum budget?</h2>
            <p>Choose the most you want to spend.</p>
            <select id="fyg-budget-select" class="fyg-budget-select">
                <option value="">Choose a budget</option>
                <option value="125">Max. €125</option>
                <option value="250">Max. €250</option>
                <option value="375">Max. €375</option>
                <option value="500">Max. €500</option>
                <option value="625">Max. €625</option>
                <option value="750">Max. €750</option>
                <option value="875">Max. €875</option>
                <option value="1000">Max. €1,000</option>
                <option value="1250">Max. €1,250</option>
                <option value="1500">Max. €1,500</option>
                <option value="1750">Max. €1,750</option>
                <option value="2000">Max. €2,000</option>
                <option value="3000">Max. €3,000</option>
                <option value="4000">Max. €4,000</option>
                <option value="5000">Max. €5,000</option>
                <option value="none">No fixed budget</option>
            </select>
            <div class="fyg-actions">
                <button class="fyg-action" id="fyg-budget-back" type="button">Back</button>
                <button class="fyg-action fyg-action-primary" id="fyg-show-matches" type="button" disabled>Show my picks</button>
            </div>
        </section>

        <section id="fyg-results-step" hidden>
            <h2>Your guitar ideas</h2>
            <p>Here are the guitar styles you picked, with your budget choice.</p>
            <p class="fyg-count" id="fyg-budget-summary"></p>
            <div id="fyg-results-list"></div>
            <button class="fyg-action" id="fyg-start-again" type="button">Start again</button>
        </section>
    </div>
    <button id="fyg-chat-button" type="button" aria-controls="fyg-chat-panel" aria-expanded="false" aria-label="Open Find Your Guitar">＋</button>

    <script>
        (function () {
            const panel = document.getElementById('fyg-chat-panel');
            const bubbleButton = document.getElementById('fyg-chat-button');
            const themeButton = document.getElementById('fyg-theme-toggle');
            let activeTheme = panel.dataset.defaultTheme || 'light';
            try {
                const savedTheme = window.localStorage.getItem('fyg-theme-preference');
                if (savedTheme === 'light' || savedTheme === 'dark') activeTheme = savedTheme;
            } catch (error) {}
            function applyTheme(theme) {
                panel.classList.toggle('fyg-theme-dark', theme === 'dark');
                themeButton.textContent = theme === 'dark' ? '☀' : '☾';
                themeButton.setAttribute('aria-label', theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
            }
            applyTheme(activeTheme);
            themeButton.addEventListener('click', function () {
                activeTheme = activeTheme === 'dark' ? 'light' : 'dark';
                applyTheme(activeTheme);
                try { window.localStorage.setItem('fyg-theme-preference', activeTheme); } catch (error) {}
            });
            const groupStep = document.getElementById('fyg-group-step');
            const shapeStep = document.getElementById('fyg-shape-step');
            const budgetStep = document.getElementById('fyg-budget-step');
            const resultsStep = document.getElementById('fyg-results-step');
            const shapeList = document.getElementById('fyg-shape-list');
            const resultsList = document.getElementById('fyg-results-list');
            const countText = document.getElementById('fyg-selection-count');
            const toBudgetButton = document.getElementById('fyg-to-budget');
            const budgetSelect = document.getElementById('fyg-budget-select');
            const showMatchesButton = document.getElementById('fyg-show-matches');
            const selectedShapes = new Set();
            let chosenGroup = 'all';

            // These are the built-in guitar styles, with optional pictures from plugin settings.
            const guitarStyles = <?php echo wp_json_encode($fyg_guitar_styles, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

            function openShapeStep(group) {
                chosenGroup = group;
                selectedShapes.clear();
                budgetSelect.value = '';
                showMatchesButton.disabled = true;
                groupStep.hidden = true;
                budgetStep.hidden = true;
                resultsStep.hidden = true;
                shapeStep.hidden = false;
                shapeList.replaceChildren();

                const availableShapes = new Map();
                guitarStyles
                    .filter(function (model) { return group === 'all' || model.group === group; })
                    .forEach(function (model) {
                        availableShapes.set(model.shape, model.name);
                    });

                if (availableShapes.size === 0) {
                    const emptyMessage = document.createElement('p');
                    emptyMessage.textContent = 'No guitar styles are available in this group yet.';
                    shapeList.appendChild(emptyMessage);
                }

                availableShapes.forEach(function (shapeName, shapeSlug) {
                    const choice = document.createElement('button');
                    choice.type = 'button';
                    choice.className = 'fyg-shape-choice';
                    choice.textContent = shapeName;
                    choice.setAttribute('aria-pressed', 'false');
                    choice.addEventListener('click', function () {
                        if (selectedShapes.has(shapeSlug)) {
                            selectedShapes.delete(shapeSlug);
                            choice.setAttribute('aria-pressed', 'false');
                        } else if (selectedShapes.size < 3) {
                            selectedShapes.add(shapeSlug);
                            choice.setAttribute('aria-pressed', 'true');
                        }
                        updateSelectionCount();
                    });
                    shapeList.appendChild(choice);
                });
                updateSelectionCount();
            }

            function updateSelectionCount() {
                countText.textContent = selectedShapes.size + ' of 3 selected';
                toBudgetButton.disabled = selectedShapes.size === 0;
            }

            document.querySelectorAll('.fyg-group-choice').forEach(function (button) {
                button.addEventListener('click', function () { openShapeStep(button.dataset.group); });
            });

            document.getElementById('fyg-unsure-link').addEventListener('click', function (event) {
                event.preventDefault();
                openShapeStep('all');
            });

            document.getElementById('fyg-back-button').addEventListener('click', function () {
                shapeStep.hidden = true;
                groupStep.hidden = false;
            });

            toBudgetButton.addEventListener('click', function () {
                shapeStep.hidden = true;
                budgetStep.hidden = false;
                panel.scrollTop = 0;
            });

            budgetSelect.addEventListener('change', function () {
                showMatchesButton.disabled = budgetSelect.value === '';
            });

            document.getElementById('fyg-budget-back').addEventListener('click', function () {
                budgetStep.hidden = true;
                shapeStep.hidden = false;
                panel.scrollTop = 0;
            });

            showMatchesButton.addEventListener('click', function () {
                resultsList.replaceChildren();
                const budgetSummary = document.getElementById('fyg-budget-summary');
                budgetSummary.textContent = budgetSelect.value === 'none'
                    ? 'Budget: no fixed maximum'
                    : 'Budget: ' + budgetSelect.options[budgetSelect.selectedIndex].text;
                const matchingModels = guitarStyles.filter(function (model) {
                    return (chosenGroup === 'all' || model.group === chosenGroup) &&
                        selectedShapes.has(model.shape);
                });

                if (matchingModels.length === 0) {
                    const emptyMessage = document.createElement('p');
                    emptyMessage.textContent = 'No published guitar models match those shapes yet.';
                    resultsList.appendChild(emptyMessage);
                }

                matchingModels.forEach(function (model) {
                    const card = document.createElement('article');
                    card.className = 'fyg-shape-card';

                    if (model.image) {
                        const picture = document.createElement('img');
                        picture.className = 'fyg-model-image';
                        picture.src = model.image;
                        picture.alt = model.name;
                        card.appendChild(picture);
                    } else {
                        const picture = document.createElement('div');
                        picture.className = 'fyg-picture-placeholder';
                        picture.textContent = 'Upload a picture in Settings → Find Your Guitar';
                        card.appendChild(picture);
                    }

                    const title = document.createElement('h3');
                    title.textContent = model.name;
                    card.appendChild(title);

                    const plus = document.createElement('p');
                    plus.textContent = 'Plus: ' + (model.plus || '');
                    const tradeoff = document.createElement('p');
                    tradeoff.textContent = 'Tradeoff: ' + (model.tradeoff || '');
                    card.append(plus, tradeoff);
                    resultsList.appendChild(card);
                });
                shapeStep.hidden = true;
                resultsStep.hidden = false;
                panel.scrollTop = 0;
            });

            document.getElementById('fyg-start-again').addEventListener('click', function () {
                resultsStep.hidden = true;
                budgetStep.hidden = true;
                groupStep.hidden = false;
                budgetSelect.value = '';
                showMatchesButton.disabled = true;
                panel.scrollTop = 0;
            });

            document.querySelectorAll('.fyg-shortcode-trigger').forEach(function (shortcodeButton) {
                shortcodeButton.addEventListener('click', function () {
                    if (panel.hidden) {
                        bubbleButton.click();
                    }
                    panel.scrollTop = 0;
                });
            });

            bubbleButton.addEventListener('click', function () {
                const isOpen = !panel.hidden;
                panel.hidden = isOpen;
                bubbleButton.setAttribute('aria-expanded', String(!isOpen));
                bubbleButton.setAttribute('aria-label', isOpen ? 'Open Find Your Guitar' : 'Close Find Your Guitar');
                bubbleButton.textContent = isOpen ? '＋' : '×';
            });
        }());
    </script>
    <?php
});
