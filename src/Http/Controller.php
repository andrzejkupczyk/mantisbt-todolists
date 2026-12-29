<?php

declare(strict_types=1);

namespace WebGarden\ToDoLists\Http;

use Slim\Http\Request;
use Slim\Http\Response;
use WebGarden\ToDoLists\Database\TasksRepository;

class Controller
{
    /**
     * @var \WebGarden\ToDoLists\Database\TasksRepository
     */
    protected $tasks;

    public function __construct(?TasksRepository $repository = null)
    {
        $this->tasks = $repository ?: new TasksRepository();
    }

    public function create(Request $request, Response $response): Response
    {
        $bugId = (int) $request->getParam('bug_id');

        if (!$this->authorize($bugId)) {
            return $response->withStatus(403);
        }

        $descriptions = preg_split('/\R/u', (string) $request->getParam('description'));

        foreach (array_filter(array_map('trim', $descriptions ?: []), function (string $description) {
            return $description !== '';
        }) as $description) {
            $this->tasks->insert([
                'bug_id' => $bugId,
                'description' => $description,
            ]);
        }

        return $this->dispatchRequestHandled($bugId, $response);
    }

    public function update(Request $request, Response $response): Response
    {
        $task = $this->tasks->findById((int) $request->getParam('id'));

        if ($task === null) {
            return $response->withStatus(404);
        }

        if (!$this->authorize($task['bug_id'])) {
            return $response->withStatus(403);
        }

        $this->tasks->update([
            'id' => $task['id'],
            'description' => $request->getParam('description', $task['description']),
            'finished' => $request->getParam('finished', $task['finished']),
        ]);

        return $this->dispatchRequestHandled($task['bug_id'], $response);
    }

    public function delete(Request $request, Response $response): Response
    {
        $task = $this->tasks->findById((int) $request->getParam('id'));

        if ($task === null) {
            return $response->withStatus(404);
        }

        if (!$this->authorize($task['bug_id'])) {
            return $response->withStatus(403);
        }

        $this->tasks->delete((string) $task['id']);

        return $this->dispatchRequestHandled($task['bug_id'], $response);
    }

    /**
     * Checks whether the current user may view and manage tasks of the given issue.
     * Also switches to the issue's project, so that its configuration applies.
     */
    private function authorize(int $bugId): bool
    {
        global $g_project_override;

        if (!bug_exists($bugId)) {
            return false;
        }

        $g_project_override = (int) bug_get_field($bugId, 'project_id');

        plugin_push_current('ToDoLists');
        $viewThreshold = (int) plugin_config_get('view_threshold');
        $manageThreshold = (int) plugin_config_get('manage_threshold');
        plugin_pop_current();

        return access_has_bug_level($viewThreshold, $bugId)
            && access_has_bug_level($manageThreshold, $bugId);
    }

    private function dispatchRequestHandled(int $bugId, Response $response): Response
    {
        event_signal('EVENT_TODOLISTS_REQUEST_HANDLED', $bugId);

        return $response;
    }
}
