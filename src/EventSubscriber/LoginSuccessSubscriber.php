<?php

namespace App\EventSubscriber;

use App\Repository\SchoolYearRepository;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Security\Http\Event\InteractiveLoginEvent;

class LoginSuccessSubscriber implements EventSubscriberInterface
{
    private RequestStack $requestStack;
    private SchoolYearRepository $schoolYearRepository;

    public function __construct(RequestStack $requestStack, SchoolYearRepository $schoolYearRepository)
    {
        $this->requestStack = $requestStack;
        $this->schoolYearRepository = $schoolYearRepository;
    }

    public static function getSubscribedEvents(): array
    {
        return [
            InteractiveLoginEvent::class => 'onLoginSuccess',
        ];
    }

    public function onLoginSuccess(InteractiveLoginEvent $event): void
    {
        $request = $event->getRequest();
        $session = $request->getSession();
        if (!$session) {
            return;
        }

        $schoolYearId = $request->request->get('schoolYear');
        if (!$schoolYearId) {
            return;
        }

        $schoolYear = $this->schoolYearRepository->find($schoolYearId);
        if (!$schoolYear) {
            return;
        }

        $session->set('school_year_id', $schoolYear->getId());
        $session->set('school_year_label', $schoolYear->getSchoolYearLabel());
    }
}
