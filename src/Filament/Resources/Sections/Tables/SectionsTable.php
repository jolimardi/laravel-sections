<?php

namespace App\Filament\Resources\Sections\Tables;

use App\Models\Section;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Enums\TextSize;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class SectionsTable {

    // Titre des groupes de la liste, par préfixe de clé : à compléter avec les pages du site.
    // Un préfixe absent d'ici s'affiche tel quel (ex. « mon-prefixe » donne « Mon Prefixe »)
    private const PAGES = [
        'home' => 'Accueil',
        'contact' => 'Contact',
        'mentions-legales' => 'Mentions légales',
    ];


    private static function page(Section $section): string {
        return Str::before($section->key, '.');
    }


    public static function configure(Table $table): Table {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable()->weight(FontWeight::Medium)->description(fn(Section $section): string => $section->subheading ?? '', 'above'),
                //TextColumn::make('subheading')->searchable()->sortable()->weight(FontWeight::Light),
                TextColumn::make('key')->searchable()->sortable()->size(TextSize::ExtraSmall),
//                TextColumn::make('template_name')->searchable(),
//                IconColumn::make('reverse')->boolean(),
//                IconColumn::make('alternative')->boolean(),
                TextColumn::make('classname')->searchable(),
//                TextColumn::make('max_width')->searchable(),
                TextColumn::make('created_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('key', 'asc')
            // Sections regroupées par page : la page est la partie de la clé avant le point ({page}.{section})
            // Groupes triés par préfixe seul (SUBSTRING_INDEX, MySQL / MariaDB) pour garder le tri choisi à l'intérieur de chaque groupe
            ->defaultGroup(
                Group::make('page')
                    ->column('key')
                    ->label('Page')
                    ->titlePrefixedWithLabel(false)
                    ->collapsible()
                    ->getKeyFromRecordUsing(fn(Section $record): string => self::page($record))
                    ->getTitleFromRecordUsing(fn(Section $record): string => self::PAGES[self::page($record)] ?? Str::headline(self::page($record)))
                    ->orderQueryUsing(fn(Builder $query, string $direction) => $query->orderByRaw("SUBSTRING_INDEX(`key`, '.', 1) $direction"))
                    ->scopeQueryByKeyUsing(fn(Builder $query, ?string $key) => $query->where(fn(Builder $query) => $query->where('key', $key)->orWhere('key', 'like', "$key.%")))
            )
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
