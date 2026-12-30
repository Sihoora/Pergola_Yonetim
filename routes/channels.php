<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chat', fn ($user) => $user->roles->isNotEmpty());
