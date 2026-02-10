import type Select from "./components/Select.svelte";

export interface ErrorCodesIndexResponse {
    errorCount: number;
    errors: Array<ErrorCode>;
    groups: {
        control: Array<SelectOption>;
        drive: Array<SelectOption>;
    }
}

export interface BalanceIndexResponse {
    addresses: SelectOption[];
    elevators: SelectOption[];
}

export interface ElevatorIndexResponse{
    elevatorDetail: ElevatorDetailForElevator
    addressDetail: AddressDetailForElevator;
    repairHistory: RepairHistoryForElevator[];
}

export interface ElevatorReportResponse{
    elevatorDetail: {
        elevatorInstallInfo: ElevatorInstallInfo;
        counterWeights: CounterWeight[];
        loadingTests: LoadingTestPair[];
    }
}

export interface ElevatorsAPIResponse {
    cities: SelectOption[];
    regions: SelectOption[];
    addresses: SelectOption[];
    elevators: ElevatorBasicInfo[];
}

export interface AddressDetailResponse{
    addressDetail: AddressDetailShow;
}

// NOTE: 通用 Select選項型別
export interface SelectOption{
    id: number;
    name: string;
    group?: number | null;
}

export interface ErrorCode {
    id: number;
    groupId: number;
    level: string;
    errorCode: string;
    errorMessage: string;
    note: string;
    parentGroup: string;
    groupName: string;
}

// TODO: 暫時沒用
export interface Group{
    id: number;
    groupName: string;
    parentId: number;
}

export interface CounterWeight{
    id: number;
    weight: number;
    count: number;
}

export interface LoadingTest{
    id: number;
    dirUp: boolean;
    loading: number;
    voltage: number;
    current: number;
    balance: number;
    measuredAt: Date | null;
}

export interface LoadingTestPair{
    up: LoadingTest | null;
    down: LoadingTest | null;
    loading: number;
}

export interface AddressDetail{
    name: string;
    regionId: number;
    road: string;
    addOption?: string;
    contact?: string;
    contactPhone?: string;
    lastUpdateUserId: number;
}

export interface AddressDetailShow extends AddressDetail{
    id: number;
    cityId: number;
    regionName: string;
    cityName: string;
}

export interface ElevatorBasicInfo{
    id: number;
    model: string;
    serialNumber: string;
    floor: number;
    speed: number;
    weight: number;
    addressId: number;
    regionId: number;
    cityId: number;
    status: string;
}

export interface ElevatorInstallInfo extends ElevatorBasicInfo{
    installDate: string;
    balance: number;
    addressName: string;
}
// NOTE: 電梯資訊頁面
export interface ElevatorDetailForElevator {
    id: number;
    modelName: string;
    serialNumber: string;
    floor: number;
    speed: number;
    weight: number;
    balance: number;
    warrantyEnd: string;
    loadingTestTime: string;
    customGroups: SelectOption[];
}
// NOTE: 電梯資訊頁面
export interface AddressDetailForElevator {
    id: number;
    name: string;
    regionName: string;
    cityName: string;
    road: string;
    option: string;
    contact?: string;
    contactPhone?: string;
}
// NOTE: 電梯資訊頁面
export interface RepairHistoryForElevator {
    id: number;
    date: string;
    repairAt: string;
    status: string;
    errorCode: string;
    parentGroup: string;
    groupName: string;
    userName: string;
    result: string | null;
}

// NOTE: 故障碼詳細資訊
export interface ErrorCodeDialog {
    error: ErrorCode | null;
    errorCategory: string;
}



