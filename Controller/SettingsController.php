<?php

namespace MauticPlugin\MauticTabdealBundle\Controller;

use Doctrine\Persistence\ManagerRegistry;
use Mautic\CoreBundle\Controller\CommonController;
use Mautic\CoreBundle\Factory\ModelFactory;
use Mautic\CoreBundle\Helper\CoreParametersHelper;
use Mautic\CoreBundle\Helper\UserHelper;
use Mautic\CoreBundle\Security\Permissions\CorePermissions;
use Mautic\CoreBundle\Service\FlashBag;
use Mautic\CoreBundle\Translation\Translator;
use MauticPlugin\MauticTabdealBundle\Form\Type\TabdealSettingsType;
use MauticPlugin\MauticTabdealBundle\Model\TabdealSettingsModel;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;

class SettingsController extends CommonController
{
    public function __construct(
        ManagerRegistry $doctrine,
        ModelFactory $modelFactory,
        UserHelper $userHelper,
        CoreParametersHelper $coreParametersHelper,
        EventDispatcherInterface $dispatcher,
        Translator $translator,
        FlashBag $flashBag,
        ?RequestStack $requestStack,
        CorePermissions $security,
        private FormFactoryInterface $formFactory,
    ) {
        parent::__construct(
            $doctrine,
            $modelFactory,
            $userHelper,
            $coreParametersHelper,
            $dispatcher,
            $translator,
            $flashBag,
            $requestStack,
            $security,
        );
    }

    public function __invoke(Request $request): Response
    {
        if (!$this->user->isAdmin()) {
            return $this->accessDenied();
        }

        $model = $this->getModel('tabdeal.settings');
        \assert($model instanceof TabdealSettingsModel);
        $entity = $model->getFirstOrCreate();

        $form = $this->formFactory->create(
            TabdealSettingsType::class,
            $entity,
            [
                'action' => $this->generateUrl('mautic_tabdeal_settings'),
            ]
        );
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $model->saveEntity($entity);
            $this->addFlashMessage('mautic.tabdeal.settings.saved', [], 'notice', 'flashes');

            return $this->redirectToRoute('mautic_tabdeal_settings');
        }

        return $this->delegateView([
            'viewParameters' => [
                'form' => $form->createView(),
            ],
            'contentTemplate' => '@MauticTabdeal/Settings/index.html.twig',
            'passthroughVars' => [
                'activeLink' => '#mautic_tabdeal_settings',
                'mauticContent' => 'tabdeal',
                'route' => $this->generateUrl('mautic_tabdeal_settings'),
            ],
        ]);
    }
}
