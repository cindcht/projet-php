
<a href="<?= htmlspecialchars($card['href']) ?>">
    <figure class="projets">
        <img
            class="imgprojets"
            src="<?= asset($card['src']) ?>"
            alt="<?= htmlspecialchars($card['alt']) ?>"
        />

        <figcaption>
            <?= htmlspecialchars($card['figcaption'] ?? '') ?>
        </figcaption>
    </figure>
</a>
