<?php

use Behat\Config\Config;
use Behat\Config\Profile;
use Behat\Config\Suite;

return (new Config())
    ->withProfile(
        (new Profile('default'))
            ->withSuite(
                (new Suite('alternate'))
                    ->withContexts('AlternateDocumentContext')
                    ->withPaths('%paths.base%/features/conversion/getAlternateDocument.feature')
            )
            ->withSuite(
                (new Suite('putconvert'))
                    ->withContexts('PutConvertContext')
                    ->withPaths('%paths.base%/features/conversion/putConvert.feature')
            )
            ->withSuite(
                (new Suite('saveas'))
                    ->withContexts('SaveAsContext')
                    ->withPaths('%paths.base%/features/conversion/saveAs.feature')
            )
            ->withSuite(
                (new Suite('putmailmerge'))
                    ->withContexts('PutExecuteMailMergeContext')
                    ->withPaths('%paths.base%/features/mailMerge/putExecuteMailMerge.feature')
            )
    );
