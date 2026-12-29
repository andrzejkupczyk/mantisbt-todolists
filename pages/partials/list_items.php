<?php declare(strict_types=1);
if (!empty($tasks)): ?>
  <ul class="<?= plugin_get_current() ?>-items <?= $canManage ? 'manageable' : '' ?>">
      <?php foreach ($tasks as $task): ?>
        <li
          id="<?= plugin_get_current() ?>-item-<?= $task['id'] ?>"
          class="<?= plugin_get_current() ?>-item <?= $task['finished'] ? 'finished' : 'unfinished' ?>"
          hx-trigger="click throttle:1s"
        >
            <span
              class="description"
                <?php if ($canManage): ?>
                  hx-post="<?= plugin_api_url('tasks') ?>"
                  hx-headers='{"x-http-method-override": "put"}'
                  hx-vals='<?= htmlspecialchars(json_encode(['id' => $task['id'], 'finished' => !$task['finished']]), ENT_QUOTES) ?>'
                <?php endif ?>
            >
                <?= $task['descriptionHtml'] ?>
            </span>
            <?php if ($canManage): ?>
              <span class="actions">
                <a
                  href
                  class="edit"
                  title="<?= plugin_lang_get('edit_task') ?>"
                  hx-post="<?= plugin_api_url('tasks') ?>"
                  hx-headers='{"x-http-method-override": "put"}'
                  hx-vals='<?= htmlspecialchars(json_encode(['id' => $task['id']]), ENT_QUOTES) ?>'
                  data-description="<?= htmlspecialchars($task['description'], ENT_QUOTES) ?>"
                  data-prompt="<?= htmlspecialchars(plugin_lang_get('enter_new_description'), ENT_QUOTES) ?>"
                >
                    <i class="fa fa-pencil"></i>
                </a>
                <a
                  href
                  title="<?= plugin_lang_get('delete_task') ?>"
                  hx-post="<?= plugin_api_url('tasks') ?>"
                  hx-headers='{"x-http-method-override": "delete"}'
                  hx-vals='<?= htmlspecialchars(json_encode(['id' => $task['id']]), ENT_QUOTES) ?>'
                    <?php if (!$task['finished']): ?>
                      hx-confirm="<?= htmlspecialchars($task['description'] . "\n\n" . plugin_lang_get('confirm_deletion'), ENT_QUOTES) ?>"
                    <?php endif ?>
                >
                    <i class="fa fa-trash"></i>
                </a>
            </span>
            <?php endif ?>
        </li>
      <?php endforeach ?>
  </ul>
<?php endif ?>
