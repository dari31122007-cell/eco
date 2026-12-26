<?php
/** @var bool $isAdmin */
if ($isAdmin):
    echo $this->render('admin-index', [
        'user' => $user,
        'stats' => $stats,
    ]);
else:
    echo $this->render('user-index', [
        'user' => $user,
        'rentalsCount' => $rentalsCount,
        'activeRentals' => $activeRentals,
    ]);
endif;
?>