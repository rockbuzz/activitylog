<?php

namespace Rockbuzz\Activitylog\Actions;

use Filament\Tables\Actions\Action;
use Rockbuzz\Activitylog\Actions\Concerns\ActionContent;

class ActivityLogTimelineTableAction extends Action
{
    use ActionContent;
}
