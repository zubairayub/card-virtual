<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\OrderResource\Pages;
use App\Filament\Admin\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationGroup = 'Sales';
    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        $pending = Order::whereIn('status', ['pending', 'processing'])->count();
        return $pending > 0 ? (string) $pending : null;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Order')->schema([
                Forms\Components\Grid::make(3)->schema([
                    Forms\Components\TextInput::make('order_number')->disabled()->dehydrated(false),
                    Forms\Components\Select::make('status')
                        ->options(Order::STATUSES)
                        ->required(),
                    Forms\Components\Select::make('payment_status')
                        ->options([
                            'unpaid' => 'Unpaid',
                            'paid' => 'Paid',
                            'refunded' => 'Refunded',
                        ])
                        ->required(),
                ]),
            ]),
            Forms\Components\Section::make('Billing')->schema([
                Forms\Components\Grid::make(2)->schema([
                    Forms\Components\TextInput::make('billing_name')->required(),
                    Forms\Components\TextInput::make('billing_email')->email()->required(),
                    Forms\Components\TextInput::make('billing_phone'),
                    Forms\Components\TextInput::make('billing_country'),
                    Forms\Components\TextInput::make('billing_city'),
                    Forms\Components\TextInput::make('billing_address'),
                ]),
            ]),
            Forms\Components\Section::make('Internal note')->schema([
                Forms\Components\Textarea::make('notes')->rows(3),
            ])->collapsed(),
        ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make('Order')->schema([
                Infolists\Components\Grid::make(4)->schema([
                    Infolists\Components\TextEntry::make('order_number')->copyable()->fontFamily('mono'),
                    Infolists\Components\TextEntry::make('status')->badge()
                        ->color(fn (string $state): string => match ($state) {
                            'paid' => 'success', 'processing' => 'warning', 'pending' => 'gray',
                            'failed', 'cancelled' => 'danger', 'refunded' => 'info', default => 'gray',
                        }),
                    Infolists\Components\TextEntry::make('total')->money('USD')->weight('bold'),
                    Infolists\Components\TextEntry::make('paid_at')->dateTime()->placeholder('Not paid yet'),
                ]),
            ]),
            Infolists\Components\Section::make('Items')->schema([
                Infolists\Components\RepeatableEntry::make('items')->schema([
                    Infolists\Components\TextEntry::make('name')->weight('bold'),
                    Infolists\Components\TextEntry::make('quantity'),
                    Infolists\Components\TextEntry::make('total')->money('USD'),
                    Infolists\Components\TextEntry::make('generated_pdf_path')
                        ->label('PDF')
                        ->placeholder('Pending')
                        ->formatStateUsing(fn ($state) => $state ? '✓ Generated' : 'Pending'),
                ])->columns(4),
            ]),
            Infolists\Components\Section::make('Customer')->schema([
                Infolists\Components\Grid::make(2)->schema([
                    Infolists\Components\TextEntry::make('billing_name'),
                    Infolists\Components\TextEntry::make('billing_email')->copyable(),
                    Infolists\Components\TextEntry::make('billing_phone')->placeholder('—'),
                    Infolists\Components\TextEntry::make('billing_address')->placeholder('—'),
                ]),
            ]),
            Infolists\Components\Section::make('Payment')->schema([
                Infolists\Components\Grid::make(3)->schema([
                    Infolists\Components\TextEntry::make('payment_method')->placeholder('—'),
                    Infolists\Components\TextEntry::make('stripe_payment_intent')->placeholder('—')->copyable(),
                    Infolists\Components\TextEntry::make('subtotal')->money('USD'),
                ]),
            ])->collapsed(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('order_number')->searchable()->fontFamily('mono')->weight('bold'),
                Tables\Columns\TextColumn::make('billing_name')->searchable()
                    ->description(fn (Order $r) => $r->billing_email),
                Tables\Columns\TextColumn::make('items_count')->counts('items')->label('Items'),
                Tables\Columns\TextColumn::make('total')->money('USD')->sortable()->weight('semibold'),
                Tables\Columns\TextColumn::make('status')->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success', 'processing' => 'warning', 'pending' => 'gray',
                        'failed', 'cancelled' => 'danger', 'refunded' => 'info', default => 'gray',
                    }),
                Tables\Columns\IconColumn::make('email_sent')->boolean()->label('Emailed'),
                Tables\Columns\TextColumn::make('created_at')->since()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(Order::STATUSES),
                Tables\Filters\Filter::make('paid')->query(fn ($q) => $q->where('status', 'paid')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('regenerate')
                    ->label('Re-send email')
                    ->icon('heroicon-m-arrow-path')
                    ->visible(fn (Order $r) => $r->status === 'paid')
                    ->action(fn (Order $r) => \App\Jobs\ProcessOrderDeliveryJob::dispatchSync($r))
                    ->successNotificationTitle('Email re-sent.'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
