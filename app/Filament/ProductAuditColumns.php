<?php

namespace App\Filament;

use Filament\Tables\Columns\TextColumn;

final class ProductAuditColumns
{
    public static function make(bool $includeCreatedAt = true, bool $showUsers = false): array
    {
        $columns = [
            TextColumn::make('createdBy.name')->label('Creado por')
                ->placeholder('Sin registro')->sortable()->toggleable(isToggledHiddenByDefault: !$showUsers),
            TextColumn::make('updatedBy.name')->label('Modificado por')
                ->placeholder('Sin registro')->sortable()->toggleable(isToggledHiddenByDefault: !$showUsers),
        ];

        if ($includeCreatedAt) {
            $columns[] = TextColumn::make('created_at')->label('Fecha de creación')
                ->dateTime('d/m/Y H:i:s', 'America/Guatemala')->sortable()->toggleable(isToggledHiddenByDefault: true);
        }
        $columns[] = TextColumn::make('updated_at')->label('Última modificación')
            ->dateTime('d/m/Y H:i:s', 'America/Guatemala')->sortable()->toggleable(isToggledHiddenByDefault: true);

        return $columns;
    }
}
