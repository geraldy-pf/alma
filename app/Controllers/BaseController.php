<?php

namespace App\Controllers;

use App\Models\EvaluationModel;
use App\Models\NotificationModel;
use App\Models\SelectionPeriodModel;
use App\Models\UserModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    /**
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * @var list<string>
     */
    protected $helpers = ['url', 'form', 'alma'];

    protected UserModel $userModel;
    protected SelectionPeriodModel $periodModel;
    protected NotificationModel $notificationModel;
    protected EvaluationModel $evaluationModel;

    protected ?array $currentUser = null;
    protected ?array $activePeriod = null;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);

        $this->userModel         = new UserModel();
        $this->periodModel       = new SelectionPeriodModel();
        $this->notificationModel = new NotificationModel();
        $this->evaluationModel   = new EvaluationModel();

        $sessionUser = session()->get('alma_user');
        if (is_array($sessionUser) && ! empty($sessionUser['id'])) {
            $fresh = $this->userModel->findActiveWithRole((int) $sessionUser['id']);
            if ($fresh) {
                $this->currentUser = $this->userModel->buildSessionPayload($fresh);
                session()->set('alma_user', $this->currentUser);
            } else {
                session()->remove('alma_user');
            }
        }

        $sessionPeriodId    = session()->get('active_period_id');
        $this->activePeriod = $this->periodModel->getActivePeriod($sessionPeriodId ? (int) $sessionPeriodId : null);
    }

    /**
     * Render workspace View with shared MVC Model context
     */
    protected function renderAlma(string $view, array $data = []): string
    {
        $periodId     = (int) ($this->activePeriod['id'] ?? 0);
        $userId       = (int) ($this->currentUser['id'] ?? 0);
        $allPeriods   = $this->periodModel->getAllOrdered();
        $notifications = [];
        $unreadCount  = 0;
        $myEvalStatus = 'belum_mengisi';

        if ($userId > 0) {
            $notifications = $this->notificationModel->getRecentForUser($userId, 12);
            $unreadCount   = $this->notificationModel->countUnreadForUser($userId);

            if ($periodId > 0) {
                $myEval = $this->evaluationModel->findByPeriodAndEvaluator($periodId, $userId);
                if ($myEval) {
                    $myEvalStatus = $myEval['status'];
                }
            }
        }

        $shared = [
            'currentUser'   => $this->currentUser,
            'activePeriod'  => $this->activePeriod,
            'allPeriods'    => $allPeriods,
            'notifications' => $notifications,
            'unreadCount'   => $unreadCount,
            'myEvalStatus'  => $myEvalStatus,
            'myEvalPending' => ($myEvalStatus !== 'selesai'),
        ];

        return view($view, array_merge($shared, $data));
    }
}
