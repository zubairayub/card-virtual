<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\TemplateResource\Pages;
use App\Models\Category;
use App\Models\Template;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class TemplateResource extends Resource
{
    protected static ?string $model = Template::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Catalog';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Grid::make(3)->schema([
                Forms\Components\Section::make('Details')->columnSpan(2)->schema([
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($set, $state, $context) => $context === 'create' ? $set('slug', Str::slug($state) . '-' . Str::random(4)) : null),
                        Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
                        Forms\Components\Select::make('category_id')->relationship('category', 'name')->required()->searchable(),
                        Forms\Components\Select::make('orientation')
                            ->options(['landscape' => 'Landscape', 'portrait' => 'Portrait', 'square' => 'Square'])
                            ->default('landscape')
                            ->required(),
                    ]),
                    Forms\Components\Textarea::make('description')->rows(3)->columnSpanFull(),
                    Forms\Components\Grid::make(2)->schema([
                        Forms\Components\TextInput::make('width')->numeric()->default(1050)->required(),
                        Forms\Components\TextInput::make('height')->numeric()->default(600)->required(),
                    ]),
                    Forms\Components\TagsInput::make('tags')->placeholder('Add tags'),
                ]),

                Forms\Components\Section::make('Pricing & Status')->columnSpan(1)->schema([
                    Forms\Components\TextInput::make('price')->numeric()->prefix('$')->default(0)->required(),
                    Forms\Components\TextInput::make('compare_price')->numeric()->prefix('$')->placeholder('Optional'),
                    Forms\Components\Toggle::make('is_active')->default(true),
                    Forms\Components\Toggle::make('is_featured'),
                    Forms\Components\Toggle::make('is_premium'),
                    Forms\Components\TextInput::make('sort_order')->numeric()->default(0),
                ]),
            ]),

            Forms\Components\Section::make('Preview & Design')->schema([
                Forms\Components\FileUpload::make('thumbnail')->image()->directory('templates')->disk('public')->imageEditor(),
                Forms\Components\KeyValue::make('design_data')->columnSpanFull()
                    ->keyLabel('Property')
                    ->valueLabel('Value')
                    ->helperText('Stored as JSON. Edit via the front-end designer or paste JSON via Tinker.'),
            ])->collapsed(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable()->weight('semibold')
                    ->description(fn (Template $r): string => $r->category?->name ?? ''),
                Tables\Columns\TextColumn::make('price')->money('USD')->sortable(),
                Tables\Columns\TextColumn::make('downloads_count')->label('Sales')->numeric()->sortable(),
                Tables\Columns\TextColumn::make('views_count')->numeric()->sortable()->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
                Tables\Columns\IconColumn::make('is_featured')->boolean()->label('Featured'),
                Tables\Columns\IconColumn::make('is_premium')->boolean()->label('Premium'),
                Tables\Columns\TextColumn::make('updated_at')->since(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Category')
                    ->options(Category::pluck('name', 'id')),
                Tables\Filters\TernaryFilter::make('is_active'),
                Tables\Filters\TernaryFilter::make('is_featured'),
                Tables\Filters\TernaryFilter::make('is_premium'),
            ])
            ->actions([
                Tables\Actions\Action::make('preview')
                    ->icon('heroicon-m-eye')
                    ->url(fn (Template $r) => route('templates.show', $r), shouldOpenInNewTab: true),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('activate')->action(fn ($records) => $records->each->update(['is_active' => true]))->icon('heroicon-m-check-circle')->color('success'),
                    Tables\Actions\BulkAction::make('deactivate')->action(fn ($records) => $records->each->update(['is_active' => false]))->icon('heroicon-m-x-circle')->color('warning'),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTemplates::route('/'),
            'create' => Pages\CreateTemplate::route('/create'),
            'edit' => Pages\EditTemplate::route('/{record}/edit'),
        ];
    }
}
