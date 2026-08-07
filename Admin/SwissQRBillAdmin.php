<?php

namespace Linderp\SuluSwissQRBillBundle\Admin;

use Sulu\Bundle\AdminBundle\Admin\Admin;
use Sulu\Bundle\AdminBundle\Admin\View\ToolbarAction;
use Sulu\Bundle\AdminBundle\Admin\View\ViewCollection;
use Sulu\Bundle\AdminBundle\Admin\View\ListViewBuilderInterface;

class SwissQRBillAdmin extends Admin
{
    public function __construct() {}

    public function configureViews(ViewCollection $viewCollection): void
    {
        if (!$viewCollection->has('sulu_contact.contacts_list')) {
            return;
        }

        $contactsListViewBuilder = $viewCollection->get('sulu_contact.contacts_list');
        if (!$contactsListViewBuilder instanceof ListViewBuilderInterface) {
            return;
        }

        $contactsListViewBuilder->addToolbarActions([
            new ToolbarAction('swiss_qr_bill.generate-pdfs', ['allow_overwrite' => true]),
        ]);
    }
}
