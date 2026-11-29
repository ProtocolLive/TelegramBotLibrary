<?php
namespace ProtocolLive\TelegramBotLibrary\TgObjects;

/**
 * This object describes the access settings of a bot.
 * @author Protocol Corporation Ltda.
 * @link https://github.com/ProtocolLive/TelegramBotLibrary
 * @link https://core.telegram.org/bots/api#botaccesssettings
 * @version 2026.11.29.00
 */
final readonly class TgBotAccessSettings{
  /**
   * If only selected users can access the bot. The bot's owner can always access it.
   */
  public bool $Restricted;
  /**
   * The list of other users who have access to the bot if the access is restricted
   * @var TgUser[]
   */
  public array $Users;

  public function __construct(
    array $Data
  ){
    if(isset($Data['is_access_restricted'])):
      $this->Restricted = true;
    else:
      $this->Restricted = false;
    endif;
    if(isset($Data['added_users'])):
      foreach($Data['added_users'] as &$user):
        $user = new TgUser($user);
      endforeach;
      $this->Users = $Data['added_users'];
    endif;
  }
}