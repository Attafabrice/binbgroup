<?php

namespace App\Support;

class PermissionLabel
{
    /**
     * "accept_offline_quote" => ['resource' => 'quote', 'action' => 'accept_offline']
     */
    public static function parse(string $name): array{
        // Sécurité : trans() peut renvoyer une string si la clé n'existe pas
        $list = trans('permissions.resources');
        $resources = is_array($list) ? array_keys($list) : [];

        // « quote_request » avant « quote » pour matcher la ressource la plus spécifique
        usort($resources, fn ($a, $b) => strlen($b) <=> strlen($a));

        foreach ($resources as $r) {
            if (str_ends_with($name, '_'.$r)) {
                return [
                    'resource' => $r,
                    'action'   => substr($name, 0, -strlen($r) - 1),
                ];
            }
        }
        return ['resource' => 'autres', 'action' => $name];
    }

    public static function action(string $name): string{
        $a = self::parse($name)['action'];

        // Action vide (ex. permission = "_quote") → on retombe sur le nom brut
        if ($a === '') {
            return $name;
        }

        $t = __('permissions.actions.'.$a);

        // Non traduite : __() renvoie la clé brute "permissions.actions.xxx"
        return is_string($t) && ! str_starts_with($t, 'permissions.')
            ? $t
            : $name;
    }

    public static function resource(string $key): string{
        if ($key === '') {
            return '';
        }

        $t = __('permissions.resources.'.$key);

        return is_string($t) && ! str_starts_with($t, 'permissions.')
            ? $t
            : ucfirst(str_replace('_', ' ', $key));
    }

    public static function role(string $name): string{
        if ($name === '') {
            return '';
        }
        $t = __('roles.'.$name);

        return is_string($t) && ! str_starts_with($t, 'roles.')
            ? $t
            : ucfirst(str_replace('_', ' ', $name));
    }
}