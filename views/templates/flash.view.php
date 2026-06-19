<?php if (isset($_SESSION['flash_error']) || isset($_SESSION['flash_success'])) { ?>
    <div class="flash-popup">
        <?php if (isset($_SESSION['flash_error'])) { ?>
            <div class="flash-popup__message flash-popup__message--error">
                <p><?= htmlspecialchars($_SESSION['flash_error']) ?></p>

                <button class="flash-popup__close" type="button">
                    ×
                </button>
            </div>

            <?php unset($_SESSION['flash_error']); ?>
        <?php } ?>

        <?php if (isset($_SESSION['flash_success'])) { ?>
            <div class="flash-popup__message flash-popup__message--success">
                <p><?= htmlspecialchars($_SESSION['flash_success']) ?></p>

                <button class="flash-popup__close" type="button">
                    ×
                </button>
            </div>

            <?php unset($_SESSION['flash_success']); ?>
        <?php } ?>
    </div>
<?php } ?>
