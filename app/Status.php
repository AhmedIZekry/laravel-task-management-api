<?php

namespace App;

enum Status:string
{
    case Pending = 'pending';
    case Complete = 'complete';
    case Canceled = 'canceled';
}
