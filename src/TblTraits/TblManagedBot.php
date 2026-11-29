<?php
namespace ProtocolLive\TelegramBotLibrary\TblTraits;
use ProtocolLive\TelegramBotLibrary\TgEnums\TgMethods;
use ProtocolLive\TelegramBotLibrary\TgObjects\TgBotAccessSettings;

/**
 * @author Protocol Corporation Ltda.
 * @link https://github.com/ProtocolLive/TelegramBotLibrary
 * @version 2026.11.29.00
 */
trait TblManagedBot{
  /**
   * Use this method to get the access settings of a managed bot
   * @param int $User User identifier of the managed bot whose access settings will be returned
   * @return TgBotAccessSettings Returns a BotAccessSettings object on success
   * @link https://core.telegram.org/bots/api#getmanagedbotaccesssettings
   */
  public function ManagedBotAccessSettingsGet(
    int $User
  ):TgBotAccessSettings{
    $param['user_id'] = $User;
    return new TgBotAccessSettings($this->ServerMethod(TgMethods::ManagedBotAccessSettingsGet, $param));
  }

  /**
   * Use this method to change the access settings of a managed bot.
   * @param int $Bot User identifier of the managed bot whose access settings will be changed
   * @param bool $Restricted If only selected users can access the bot. The bot's owner can always access it.
   * @param array $Users A JSON-serialized list of up to 10 identifiers of users who will have access to the bot in addition to its owner. Ignored if is_access_restricted is False.
   * @return true Returns True on success.
   * @link https://core.telegram.org/bots/api#setmanagedbotaccesssettings
   */
  public function ManagedBotAccessSettingsSet(
    int $Bot,
    bool $Restricted,
    array $Users = []
  ):true{
    $param['user_id'] = $Bot;
    $param['is_access_restricted'] = $Restricted;
    $param['added_user_ids'] = $Users;
    return $this->ServerMethod(TgMethods::ManagedBotAccessSettingsSet, $param);
  }
}