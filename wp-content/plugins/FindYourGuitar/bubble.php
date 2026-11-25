<?php

if (!defined('ABSPATH')) {
    exit;
}

// WordPress prints the bubble at the end of the page.
$fyg_frontend_hook = 'wp_footer';

add_action($fyg_frontend_hook, function () {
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
        .fyg-shape-card { margin-top: 12px; padding: 12px; border: 1px solid #ddd; border-radius: 8px; }
        .fyg-picture-placeholder { display: grid; min-height: 90px; margin-bottom: 10px; place-items: center; background: #eee; color: #555; border-radius: 5px; }
        .fyg-shape-card h3 { margin: 0 0 6px; font-size: 17px; }
        .fyg-shape-card p { margin: 5px 0; }
        .fyg-count { margin-top: 8px !important; color: #555; font-size: 14px; }
    </style>

    <div id="fyg-chat-panel" hidden>
        <section id="fyg-group-step">
            <h2>Find Your Guitar</h2>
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
                <button class="fyg-action fyg-action-primary" id="fyg-show-matches" type="button" disabled>Show my picks</button>
            </div>
        </section>

        <section id="fyg-results-step" hidden>
            <h2>Your guitar ideas</h2>
            <p>Here are the styles you picked. We’ll improve the matching after adding sound and budget questions.</p>
            <div id="fyg-results-list"></div>
            <button class="fyg-action" id="fyg-start-again" type="button">Start again</button>
        </section>
    </div>
    <button id="fyg-chat-button" type="button" aria-controls="fyg-chat-panel" aria-expanded="false" aria-label="Open Find Your Guitar">＋</button>

    <script>
        (function () {
            const panel = document.getElementById('fyg-chat-panel');
            const bubbleButton = document.getElementById('fyg-chat-button');
            const groupStep = document.getElementById('fyg-group-step');
            const shapeStep = document.getElementById('fyg-shape-step');
            const resultsStep = document.getElementById('fyg-results-step');
            const shapeList = document.getElementById('fyg-shape-list');
            const resultsList = document.getElementById('fyg-results-list');
            const countText = document.getElementById('fyg-selection-count');
            const showMatchesButton = document.getElementById('fyg-show-matches');
            const selectedShapes = new Set();
            let chosenGroup = 'all';

            // Prototype data: each style has a short plus and tradeoff.
            const guitarStyles = [
                { name: 'Stratocaster style', group: 'electric', plus: 'Bright, clear and versatile.', tradeoff: 'The tremolo bridge and controls can take time to learn.' },
                { name: 'Telecaster style', group: 'electric', plus: 'Clear, punchy sound with simple controls.', tradeoff: 'Its bright sound may feel sharp to some players.' },
                { name: 'Jaguar style', group: 'electric', plus: 'Distinctive offset shape and lots of sound options.', tradeoff: 'The extra switches can feel confusing at first.' },
                { name: 'Mustang style', group: 'electric', plus: 'Compact body and shorter scale feel.', tradeoff: 'It has a different feel from a standard full-scale guitar.' },
                { name: 'Les Paul style', group: 'electric', plus: 'Full, warm sound and a familiar single-cut shape.', tradeoff: 'Many models are heavier than other electric guitars.' },
                { name: 'SG style', group: 'electric', plus: 'Lightweight double-cut shape with easy upper-fret access.', tradeoff: 'The neck can feel unbalanced to some players.' },
                { name: 'Semi-hollow style', group: 'electric', plus: 'Airy, resonant sound with a wide range of tones.', tradeoff: 'It can feed back more at loud volumes.' },
                { name: 'Explorer style', group: 'electric', plus: 'Bold angular shape and strong rock sound.', tradeoff: 'The large shape may be awkward while sitting.' },
                { name: 'Flying V style', group: 'electric', plus: 'Distinctive shape and easy access to high frets.', tradeoff: 'The V shape can be tricky to play sitting down.' },
                { name: 'Firebird style', group: 'electric', plus: 'Unusual look with a bright, cutting voice.', tradeoff: 'Its long body shape may not suit everyone.' },
                { name: 'Superstrat style', group: 'electric', plus: 'Modern, fast-playing design that suits many sounds.', tradeoff: 'Some versions have controls or bridges that need extra setup.' },
                { name: 'Dreadnought acoustic', group: 'acoustic', plus: 'Big, full sound that works well for strumming.', tradeoff: 'The body can feel large for some players.' },
                { name: 'Concert acoustic', group: 'acoustic', plus: 'Balanced sound in a comfortable body size.', tradeoff: 'It may not sound as loud or bass-heavy as a jumbo.' },
                { name: 'Parlor acoustic', group: 'acoustic', plus: 'Small body that is easy to carry and hold.', tradeoff: 'The sound is usually less powerful than larger acoustics.' },
                { name: 'Jumbo acoustic', group: 'acoustic', plus: 'Large, loud sound with strong bass.', tradeoff: 'The body is big to hold.' },
                { name: 'Classical acoustic', group: 'acoustic', plus: 'Nylon strings feel gentle on the fingers.', tradeoff: 'Nylon strings have a different feel and sound from steel strings.' },
                { name: 'Dreadnought acoustic-electric', group: 'acoustic-electric', plus: 'Full acoustic sound and can plug into an amplifier.', tradeoff: 'The larger body may feel bulky.' },
                { name: 'Concert acoustic-electric', group: 'acoustic-electric', plus: 'Comfortable size and can plug into an amplifier.', tradeoff: 'It may have less bass than a larger acoustic-electric.' },
                { name: 'Parlor acoustic-electric', group: 'acoustic-electric', plus: 'Compact body and can plug into an amplifier.', tradeoff: 'The smaller body usually sounds quieter unplugged.' }
            ];

            function openShapeStep(group) {
                chosenGroup = group;
                selectedShapes.clear();
                groupStep.hidden = true;
                resultsStep.hidden = true;
                shapeStep.hidden = false;
                shapeList.replaceChildren();

                guitarStyles
                    .filter(function (style) { return group === 'all' || style.group === group; })
                    .forEach(function (style) {
                        const choice = document.createElement('button');
                        choice.type = 'button';
                        choice.className = 'fyg-shape-choice';
                        choice.textContent = style.name;
                        choice.setAttribute('aria-pressed', 'false');
                        choice.addEventListener('click', function () {
                            if (selectedShapes.has(style.name)) {
                                selectedShapes.delete(style.name);
                                choice.setAttribute('aria-pressed', 'false');
                            } else if (selectedShapes.size < 3) {
                                selectedShapes.add(style.name);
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
                showMatchesButton.disabled = selectedShapes.size === 0;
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

            showMatchesButton.addEventListener('click', function () {
                resultsList.replaceChildren();
                guitarStyles.filter(function (style) { return selectedShapes.has(style.name); })
                    .forEach(function (style) {
                        const card = document.createElement('article');
                        card.className = 'fyg-shape-card';

                        const picture = document.createElement('div');
                        picture.className = 'fyg-picture-placeholder';
                        picture.textContent = 'Picture placeholder';

                        const title = document.createElement('h3');
                        title.textContent = style.name;
                        const plus = document.createElement('p');
                        plus.textContent = 'Plus: ' + style.plus;
                        const tradeoff = document.createElement('p');
                        tradeoff.textContent = 'Tradeoff: ' + style.tradeoff;

                        card.append(picture, title, plus, tradeoff);
                        resultsList.appendChild(card);
                    });
                shapeStep.hidden = true;
                resultsStep.hidden = false;
            });

            document.getElementById('fyg-start-again').addEventListener('click', function () {
                resultsStep.hidden = true;
                groupStep.hidden = false;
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