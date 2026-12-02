<?php

namespace App\Policies;

use App\Enums\DocumentType;
use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function before(User $user, string $ability): ?bool{
        return $user->is_active && $user->hasRole('super_admin') ? true : null;
    }

    /** Rôles staff autorisés à créer/modifier des documents (create/update). */
    private const FULL_ACCESS_ROLES = ['admin', 'chef_projet'];

    private function clientId(User $user): ?int{
        return $user->client()->value('id');
    }

    public function viewAny(User $user): bool{
        return $user->is_active
            && ($user->isStaff() ? $user->can('view_document') : true);
    }

    public function view(User $user, Document $document): bool{
        if (! $user->is_active) {
            return false;
        }

        if (! $user->isStaff()) { // client : ses documents publiés uniquement
            return $document->is_visible_to_client
                && $this->clientId($user) === $document->client_id;
        }

        // Devis : permission dédiée, distincte de l'accès document générique
        if ($document->type === DocumentType::Devis) {
            return $user->can('view_quote');
        }
        return $user->can('download_document');
    }

    public function download(User $user, Document $document): bool{
        return $this->view($user, $document);
    }

    public function create(User $user): bool{
        return $user->is_active
            && $user->isStaff()
            && $user->hasAnyRole(self::FULL_ACCESS_ROLES);
    }

    public function update(User $user, Document $document): bool{
        return $this->create($user);
    }

    public function delete(User $user, Document $document): bool{
        return $user->is_active && $user->hasRole('admin');
    }

    public function restore(User $user, Document $document): bool{
        return $this->delete($user, $document);
    }

    public function forceDelete(User $user, Document $document): bool{
        return $this->delete($user, $document);
    }
}