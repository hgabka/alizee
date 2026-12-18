<?php

namespace App\Admin\Extensions;

use Sonata\AdminBundle\Admin\AbstractAdminExtension;
use Sonata\AdminBundle\Datagrid\DatagridMapper;

/**
 * @extends AbstractAdminExtension<object>
 */
final class CommonExtension extends AbstractAdminExtension
{
    /**
     * @param DatagridMapper<object> $datagridMapper
     */
    public function configureDatagridFilters(DatagridMapper $datagridMapper): void
    {
        foreach ($datagridMapper->keys() as $key) {
            $field = $datagridMapper->get($key);
            $field->setOption('advanced_filter', false);
        }
    }
}
