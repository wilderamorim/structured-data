<?php

declare(strict_types=1);

// Stand-ins for what the Inertia and Livewire page of the documentation uses, so that its examples can run.

namespace Inertia {
    if (! class_exists(Inertia::class)) {
        final class Inertia
        {
            /**
             * @param array<string, mixed> $props
             *
             * @return array<string, mixed>
             */
            public static function render(string $component, array $props): array
            {
                return $props;
            }
        }
    }
}

namespace Livewire {
    if (! class_exists(Component::class)) {
        abstract class Component {}
    }
}
