<?php

namespace App\Filament\Resources;

use App\Models\Project;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\ProjectResource\Pages;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';
    protected static ?string $navigationGroup = 'portofolio management';
    protected static ?string $navigationLabel = 'Projects';

    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\Section::make('Project Info')
                ->schema([
                    Forms\Components\TextInput::make('project_title')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\Select::make('project_type')
                        ->options([
                            'web' => 'Web',
                            'mobile' => 'Mobile',
                            'desktop' => 'Desktop',
                        ])
                        ->nullable(),

                    Forms\Components\TextInput::make('client_name')
                        ->maxLength(255),

                    Forms\Components\TextInput::make('role')
                        ->maxLength(255),
                ])->columns(2),

            Forms\Components\Section::make('Timeline')
                ->schema([
                    Forms\Components\DatePicker::make('start_date'),

                    Forms\Components\DatePicker::make('end_date')
                        ->disabled(fn ($get) => $get('is_ongoing'))
                        ->afterOrEqual('start_date'),

                    Forms\Components\Toggle::make('is_ongoing')
                        ->label('Ongoing Project')
                        ->reactive()
                        ->afterStateUpdated(fn ($set) => $set('end_date', null)),
                ])->columns(3),

            Forms\Components\Section::make('Details')
                ->schema([
                    Forms\Components\Textarea::make('description')
                        ->rows(4)
                        ->columnSpanFull(),

                    // Technologies sebagai tags
                    Forms\Components\TagsInput::make('technologies')
                        ->placeholder('Laravel, Vue, MySQL')
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Links')
                ->schema([
                    Forms\Components\TextInput::make('project_url')
                        ->url()
                        ->placeholder('https://example.com'),

                    Forms\Components\TextInput::make('github_url')
                        ->url()
                        ->placeholder('https://github.com/...'),
                ])->columns(2),

            Forms\Components\FileUpload::make('thumbnail')
                ->image()
                ->directory('projects')
                ->imagePreviewHeight('150')
                ->nullable(),

            // hanya admin
            Forms\Components\Select::make('user_id')
                ->relationship('user', 'name')
                ->searchable()
                ->visible(fn () => auth()->user()?->is_admin ?? false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail')
                    ->label('Preview')
                    ->square(),

                Tables\Columns\TextColumn::make('project_title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('project_type')
                    ->colors([
                        'primary' => 'web',
                        'success' => 'mobile',
                        'warning' => 'desktop',
                    ]),

                Tables\Columns\TextColumn::make('role')
                    ->toggleable(),

                Tables\Columns\TextColumn::make('start_date')
                    ->date(),

                Tables\Columns\TextColumn::make('end_date')
                    ->date()
                    ->placeholder('Present'),

                Tables\Columns\IconColumn::make('is_ongoing')
                    ->boolean()
                    ->label('Ongoing'),

                Tables\Columns\TextColumn::make('created_at')
                    ->since(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('project_type')
                    ->options([
                        'web' => 'Web',
                        'mobile' => 'Mobile',
                        'desktop' => 'Desktop',
                    ]),

                Tables\Filters\TernaryFilter::make('is_ongoing')
                    ->label('Ongoing'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),

                Tables\Actions\EditAction::make(),

                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('start_date', 'desc');
    }

    /*
    |--------------------------------------------------------------------------
    | Multi-tenant (user hanya lihat datanya sendiri)
    |--------------------------------------------------------------------------
    */
    public static function getEloquentQuery(): Builder
    {
        if (auth()->user()?->is_admin) {
            return parent::getEloquentQuery();
        }

        return parent::getEloquentQuery()
            ->where('user_id', auth()->id());
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}